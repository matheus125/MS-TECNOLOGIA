<?php

namespace App\Http\Controllers\Api;

use App\Models\BackupLog;
use App\Models\MaintenanceSetting;
use App\Http\Requests\Backup\RunBackupRequest;
use App\Http\Controllers\Api\BackupController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class MaintenanceController extends ApiController
{
    public function status(): JsonResponse
    {
        return $this->ok([
            'environment' => app()->environment(),
            'debug' => config('app.debug'),
            'maintenance' => MaintenanceSetting::orderByDesc('id')->first(),
            'version' => is_file(base_path('../../version.json')) ? json_decode((string) file_get_contents(base_path('../../version.json')), true) : null,
            'storage_mb' => round($this->directorySize(storage_path()) / 1024 / 1024, 2),
            'queue' => config('queue.default'),
            'scheduler' => 'configure cron: php artisan schedule:run',
        ]);
    }

    public function clearCache(): JsonResponse
    {
        Artisan::call('optimize:clear');
        return $this->ok(['output' => Artisan::output()], 'Caches limpos com sucesso.');
    }

    public function runBackup(Request $request): JsonResponse
    {
        $backupRequest = RunBackupRequest::createFrom($request);
        $backupRequest->setUserResolver(fn () => $request->user());
        return app(BackupController::class)->run($backupRequest);
    }

    public function toggle(Request $request): JsonResponse
    {
        $data = $request->validate(['enabled' => ['required', 'boolean'], 'message' => ['nullable', 'string', 'max:500'], 'allowed_ips' => ['nullable', 'array'], 'allowed_ips.*' => ['ip']]);
        $setting = MaintenanceSetting::create([...$data, 'started_at' => $data['enabled'] ? now() : null, 'ended_at' => $data['enabled'] ? null : now()]);
        return $this->ok($setting, $data['enabled'] ? 'Modo manutenção ativado.' : 'Modo manutenção desativado.');
    }

    public function logs(): JsonResponse
    {
        return $this->ok([
            'laravel' => collect(File::glob(storage_path('logs/*.log')))
                ->map(fn ($path) => ['file' => basename($path), 'size' => filesize($path), 'updated_at' => date('c', filemtime($path))])
                ->values(),
        ]);
    }

    private function directorySize(string $path): int
    {
        return collect(File::allFiles($path))->sum(fn ($file) => $file->getSize());
    }
}
