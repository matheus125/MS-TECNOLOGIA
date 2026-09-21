<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Http\Controllers\Api\BackupController;
use App\Http\Requests\Backup\RunBackupRequest;
use Illuminate\Http\Request;

class RunBackupJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $type = 'full', public ?int $creatorId = null) {}

    public function handle(): void
    {
        $request = Request::create('/api/backups/run', 'POST', ['type' => $this->type]);
        $form = RunBackupRequest::createFrom($request);
        $form->setUserResolver(fn () => $this->creatorId ? \App\Models\User::find($this->creatorId) : null);
        app(BackupController::class)->run($form);
    }
}
