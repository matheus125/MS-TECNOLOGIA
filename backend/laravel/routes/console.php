<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schedule;
use App\Services\ReminderService;
use App\Jobs\GenerateRecurringInvoicesJob;
use App\Jobs\RunBackupJob;
use App\Jobs\RefreshSupportSlaJob;
use App\Jobs\ExpireContractsJob;
use App\Jobs\MarkOverdueInvoicesJob;
use App\Models\BackupLog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('ms:install', function (): int {
    $this->info('Iniciando instalação da MS-TECNOLOGIA...');

    if (! File::exists(base_path('.env'))) {
        $this->error('Arquivo .env não encontrado.');
        return self::FAILURE;
    }

    try {
        DB::connection()->getPdo();
        $this->info('Banco de dados: OK');
    } catch (\Throwable $exception) {
        $this->error('Falha ao conectar ao banco: '.$exception->getMessage());
        return self::FAILURE;
    }

    Artisan::call('migrate', ['--force' => true]);
    $this->line(Artisan::output());

    Artisan::call('db:seed', ['--force' => true]);
    $this->line(Artisan::output());

    Artisan::call('storage:link');
    $this->line(Artisan::output());

    $this->info('Instalação concluída.');
    return self::SUCCESS;
})->purpose('Instala ou atualiza a estrutura principal da MS-TECNOLOGIA');

Artisan::command('ms:diagnose', function (): int {
    $checks = [
        'APP_ENV' => app()->environment(),
        'APP_DEBUG' => config('app.debug') ? 'true' : 'false',
        'Banco' => rescue(fn () => DB::connection()->getPdo() ? 'ok' : 'erro', 'erro'),
        'Storage gravável' => is_writable(storage_path()) ? 'ok' : 'erro',
        'Cache gravável' => is_writable(storage_path('framework/cache')) ? 'ok' : 'erro',
        'Queue' => config('queue.default'),
        'SMTP' => config('mail.default'),
        'Sanctum tokens' => Schema::hasTable('personal_access_tokens') ? 'ok' : 'pendente',
        'Versão' => File::exists(base_path('../../version.json')) ? File::get(base_path('../../version.json')) : 'não informada',
    ];

    foreach ($checks as $label => $value) {
        $this->line("{$label}: ".(is_string($value) ? $value : json_encode($value)));
    }

    return self::SUCCESS;
})->purpose('Diagnostica ambiente, banco, storage, queue, SMTP e versão');

Artisan::command('ms:release-check', function (): int {
    $checks = [
        'APP_KEY configurada' => filled(config('app.key')),
        'storage gravável' => is_writable(storage_path()),
        'filesystem padrão privado' => config('filesystems.default') !== 'public',
        'segredo de webhook configurado' => filled(config('services.payment_webhook_secret')),
        'queue assíncrona em produção' => app()->environment('production') ? config('queue.default') !== 'sync' : true,
        'APP_DEBUG desativado em produção' => app()->environment('production') ? ! config('app.debug') : true,
        'migrations sem pendências' => rescue(function (): bool {
            Artisan::call('migrate:status', ['--no-ansi' => true]);
            return ! str_contains(Artisan::output(), 'Pending');
        }, false),
        'backup validado recente' => rescue(fn () => BackupLog::where('status', 'success')->whereNotNull('validated_at')->where('validated_at', '>=', now()->subDay())->exists(), false),
    ];

    foreach ($checks as $label => $passed) $this->line(($passed ? '<fg=green>PASS</>' : '<fg=red>FAIL</>')." {$label}");
    $failed = count(array_filter($checks, fn ($passed) => ! $passed));
    $this->line("Gate: ".($failed ? 'BLOCKED' : 'READY'));
    return $failed ? self::FAILURE : self::SUCCESS;
})->purpose('Valida os critérios P0 antes de liberar uma versão');

Schedule::command('queue:prune-failed --hours=168')->daily();
Schedule::job(new MarkOverdueInvoicesJob())->dailyAt('02:00');
Schedule::call(fn () => app(ReminderService::class)->createDueReminders())->hourly();
Schedule::job(new GenerateRecurringInvoicesJob())->dailyAt('03:00');
Schedule::job(new RunBackupJob('database'))->dailyAt('01:00');
Schedule::call(function (): void {
    BackupLog::whereNotNull('retention_until')->where('retention_until', '<', now())->get()->each(function (BackupLog $backup): void {
        if ($backup->file_path) Storage::disk('local')->delete($backup->file_path);
        $backup->delete();
    });
})->dailyAt('05:00');
Schedule::job(new ExpireContractsJob())->dailyAt('04:00');
Schedule::job(new RefreshSupportSlaJob())->everyFifteenMinutes();

Schedule::job(new \App\Jobs\AggregateSiteAnalyticsJob())->hourly()->withoutOverlapping();
Schedule::job(new \App\Jobs\PruneSiteAnalyticsJob())->dailyAt('05:30')->withoutOverlapping();
Artisan::command('ms:analytics-aggregate', function () {
    app()->call([new \App\Jobs\AggregateSiteAnalyticsJob, 'handle']);
    $this->info('Agregação de analytics concluída.');
});
