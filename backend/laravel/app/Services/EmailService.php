<?php

namespace App\Services;

use App\Models\EmailLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EmailService
{
    public function sendModel(Model $model, string $recipient, string $subject, string $body): EmailLog
    {
        $log = EmailLog::create([
            'related_type' => $model::class,
            'related_id' => $model->getKey(),
            'recipient_email' => $recipient,
            'subject' => $subject,
            'status' => 'pending',
        ]);

        $log->update(['status' => 'prepared', 'message' => 'Email preparado para envio.']);

        // O mailer log/array apenas registra a mensagem localmente. Não há
        // confirmação de entrega nesse modo e, portanto, não marcamos como sent.
        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            $log->update(['message' => 'Email preparado; mailer de desenvolvimento não comprova envio.']);
            return $log->fresh();
        }

        try {
            Mail::raw($body, fn ($message) => $message->to($recipient)->subject($subject));
            $log->update(['status' => 'sent', 'sent_at' => now(), 'message' => 'Email enviado.']);
        } catch (Throwable $exception) {
            $log->update(['status' => 'failed', 'message' => $exception->getMessage()]);
        }

        return $log;
    }
}
