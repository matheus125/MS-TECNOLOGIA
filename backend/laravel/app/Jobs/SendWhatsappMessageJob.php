<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\WhatsappMessage;
use App\Services\WhatsappService;

class SendWhatsappMessageJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $messageId) {}

    public function handle(): void
    {
        $message = WhatsappMessage::find($this->messageId);
        if ($message && $message->status === 'pending') app(WhatsappService::class)->markPrepared($message);
    }
}
