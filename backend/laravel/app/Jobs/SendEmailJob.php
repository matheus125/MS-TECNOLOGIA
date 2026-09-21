<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Services\EmailService;

class SendEmailJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public array $payload = []) {}

    public function handle(): void
    {
        if (! empty($this->payload['model']) && ! empty($this->payload['recipient'])) {
            app(EmailService::class)->sendModel($this->payload['model'], $this->payload['recipient'], $this->payload['subject'] ?? '', $this->payload['body'] ?? '');
        }
    }
}
