<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Backup\RunBackupRequest;
use App\Models\BackupLog;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class BackupController extends ApiController
{
    public function index(Request $request)
    {
        $query = BackupLog::query()->with('creator')->latest();
        $query->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function run(RunBackupRequest $request)
    {
        $type = $request->validated('type') ?? 'database';
        $backup = BackupLog::create([
            'type' => $type,
            'status' => 'running',
            'started_at' => now(),
            'created_by' => $request->user()?->id,
        ]);

        try {
            $path = match ($type) {
                'files' => $this->createFilesBackup($backup),
                'full' => $this->createFullBackup($backup),
                default => $this->createDatabaseBackup($backup),
            };
            abort_unless(Storage::disk('local')->exists($path) && Storage::disk('local')->size($path) > 0, 422, 'Backup sem conteúdo.');
            $checksum = hash_file('sha256', Storage::disk('local')->path($path));

            $backup->update([
                'status' => 'success',
                'file_path' => $path,
                'file_size' => Storage::disk('local')->size($path),
                'checksum' => $checksum,
                'validated_at' => now(),
                'retention_until' => now()->addDays(30),
                'message' => 'Backup gerado com sucesso.',
                'finished_at' => now(),
            ]);

            $this->audit($request, 'run_backup', 'backup', "Backup {$type} executado com sucesso.");
            app(NotificationService::class)->notifyRoles(
                ['admin', 'super_admin'],
                'Backup concluído',
                "Backup {$type} executado com sucesso.",
                'system',
                'backups',
                $backup,
            );

            return $this->created($backup->fresh(), 'Backup executado com sucesso.');
        } catch (\Throwable $exception) {
            $backup->update([
                'status' => 'failed',
                'message' => $exception->getMessage(),
                'finished_at' => now(),
            ]);

            report($exception);
            $this->audit($request, 'backup_failed', 'backup', $exception->getMessage());
            app(NotificationService::class)->notifyRoles(
                ['admin', 'super_admin'],
                'Backup falhou',
                'Não foi possível executar o backup: '.$exception->getMessage(),
                'error',
                'backups',
                $backup,
            );

            return response()->json([
                'success' => false,
                'message' => 'Não foi possível executar o backup.',
                'errors' => ['backup' => [$exception->getMessage()]],
                'data' => $backup->fresh(),
            ], 422);
        }
    }

    public function download(Request $request, BackupLog $backup)
    {
        abort_unless($backup->status === 'success' && $backup->file_path, 404, 'Backup não encontrado.');
        abort_unless(Storage::disk('local')->exists($backup->file_path), 404, 'Arquivo de backup não encontrado.');
        abort_unless(! $backup->checksum || hash_file('sha256', Storage::disk('local')->path($backup->file_path)) === $backup->checksum, 422, 'Integridade do backup inválida.');

        $this->audit($request, 'download_backup', 'backup', "Backup {$backup->id} baixado.");

        return Storage::disk('local')->download($backup->file_path);
    }

    public function restore(Request $request, BackupLog $backup)
    {
        $data = $request->validate(['dry_run' => ['sometimes', 'boolean']]);
        abort_unless($data['dry_run'] ?? true, 422, 'A restauração efetiva exige execução operacional controlada.');
        abort_unless($backup->status === 'success' && $backup->file_path && Storage::disk('local')->exists($backup->file_path), 404, 'Backup não encontrado.');
        abort_unless(! $backup->checksum || hash_file('sha256', Storage::disk('local')->path($backup->file_path)) === $backup->checksum, 422, 'Integridade do backup inválida.');
        $result = ['type' => $backup->type, 'validated' => true, 'mode' => 'isolated_dry_run'];
        $temporary = storage_path('framework/testing/restore-'.$backup->id.'-'.uniqid());
        File::ensureDirectoryExists($temporary);
        try {
            if ($backup->type === 'full') {
                $zip = new \ZipArchive();
                abort_unless($zip->open(Storage::disk('local')->path($backup->file_path)) === true, 422, 'Não foi possível abrir o backup FULL.');
                $zip->extractTo($temporary); $zip->close();
                $database = collect(File::allFiles($temporary))->first(fn ($file) => str_contains($file->getFilename(), 'database-'));
                abort_unless($database, 422, 'Backup FULL sem banco de dados.');
                $result['files'] = count(File::allFiles($temporary));
                if (config('database.default') === 'sqlite') {
                    $pdo = new \PDO('sqlite:'.$database->getPathname());
                    abort_unless($pdo->query('PRAGMA integrity_check')->fetchColumn() === 'ok', 422, 'Banco restaurado falhou na integridade.');
                }
            }
        } finally { File::deleteDirectory($temporary); }
        return $this->ok($result, 'Restauração validada em ambiente isolado.');
    }

    private function createDatabaseBackup(BackupLog $backup): string
    {
        $driver = config('database.default');
        $directory = 'backups';
        $fileName = "database-{$driver}-{$backup->id}-".now()->format('YmdHis').'.sql';
        $path = "{$directory}/{$fileName}";

        Storage::disk('local')->makeDirectory($directory);
        $absolutePath = Storage::disk('local')->path($path);

        if ($driver === 'sqlite') {
            $database = config('database.connections.sqlite.database');
            File::copy($database, $absolutePath);

            return $path;
        }

        if ($driver === 'mysql') {
            $command = [
                'mysqldump',
                '-h'.config('database.connections.mysql.host'),
                '-P'.config('database.connections.mysql.port'),
                '-u'.config('database.connections.mysql.username'),
                config('database.connections.mysql.database'),
            ];

            $password = config('database.connections.mysql.password');
            if ($password) {
                array_splice($command, 4, 0, ['-p'.$password]);
            }

            $process = new Process($command);
            $process->setTimeout(120);
            $process->run();

            if (! $process->isSuccessful()) {
                throw new \RuntimeException(trim($process->getErrorOutput()) ?: 'Falha ao executar mysqldump.');
            }

            File::put($absolutePath, $process->getOutput());

            return $path;
        }

        throw new \RuntimeException("Backup automático ainda não configurado para o driver {$driver}.");
    }

    private function createFilesBackup(BackupLog $backup): string
    {
        $path = 'backups/files-'.$backup->id.'-'.now()->format('YmdHis').'.zip';
        $this->zipStorage($path);
        return $path;
    }

    private function createFullBackup(BackupLog $backup): string
    {
        $databasePath = $this->createDatabaseBackup($backup);
        $path = 'backups/full-'.$backup->id.'-'.now()->format('YmdHis').'.zip';
        $this->zipStorage($path, [$databasePath]);
        Storage::disk('local')->delete($databasePath);
        return $path;
    }

    private function zipStorage(string $path, array $extra = []): void
    {
        $zip = new \ZipArchive();
        $absolute = Storage::disk('local')->path($path);
        Storage::disk('local')->makeDirectory('backups');
        abort_unless($zip->open($absolute, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true, 422, 'Não foi possível criar o arquivo de backup.');
        foreach ($extra as $file) {
            $zip->addFile(Storage::disk('local')->path($file), $file);
        }
        $root = Storage::disk('local')->path('');
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            if (! $file->isFile()) continue;
            $relative = str_replace($root.DIRECTORY_SEPARATOR, '', $file->getPathname());
            if (str_starts_with($relative, 'backups'.DIRECTORY_SEPARATOR)) continue;
            $zip->addFile($file->getPathname(), 'storage/'.$relative);
        }
        $zip->addFromString('manifest.json', json_encode(['generated_at' => now()->toISOString(), 'kind' => $extra ? 'full' : 'files'], JSON_PRETTY_PRINT));
        $zip->close();

        abort_unless(is_file($absolute) && filesize($absolute) > 0, 422, 'Backup vazio.');
    }
}
