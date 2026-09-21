<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\WhatsappClick;
use App\Models\WhatsappMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;

class WhatsappService
{
    public function queueMessage(array $data): WhatsappMessage
    {
        if (! empty($data['idempotency_key'])) {
            $existing = WhatsappMessage::where('idempotency_key', $data['idempotency_key'])->first();
            if ($existing) return $existing;
        }
        return WhatsappMessage::create([
            'tenant_id' => $data['tenant_id'] ?? null,
            'client_id' => $data['client_id'] ?? null,
            'user_id' => $data['user_id'] ?? null,
            'phone' => preg_replace('/\D+/', '', (string) $data['phone']),
            'message' => trim((string) $data['message']),
            'type' => $data['type'] ?? 'custom',
            'status' => 'pending',
            'provider' => $data['provider'] ?? 'manual',
            'idempotency_key' => $data['idempotency_key'] ?? null,
        ]);
    }

    public function markPrepared(WhatsappMessage $message): WhatsappMessage
    {
        $message->update([
            'status' => 'prepared',
            'provider_response' => ['mode' => 'prepared_for_external_provider', 'delivered' => false],
        ]);

        return $message;
    }

    public function dispatch(WhatsappMessage $message): WhatsappMessage
    {
        if (config('whatsapp.driver') !== 'cloud_api') {
            return $message->fresh();
        }

        $token = config('whatsapp.cloud_api_token');
        $phoneNumberId = config('whatsapp.cloud_phone_number_id');
        if (! $token || ! $phoneNumberId) {
            $message->update(['status' => 'failed', 'provider_response' => ['error' => 'WhatsApp Cloud API não configurada.']]);
            return $message->fresh();
        }

        try {
            $response = Http::withToken($token)
                ->timeout(15)
                ->post(sprintf('https://graph.facebook.com/%s/%s/messages', config('whatsapp.cloud_api_version'), $phoneNumberId), [
                    'messaging_product' => 'whatsapp',
                    'to' => $message->phone,
                    'type' => 'text',
                    'text' => ['body' => $message->message],
                ]);

            if ($response->successful()) {
                $message->update(['status' => 'sent', 'sent_at' => now(), 'provider' => 'meta_cloud_api', 'provider_response' => $response->json()]);
            } else {
                $message->update(['status' => 'failed', 'provider' => 'meta_cloud_api', 'provider_response' => ['http_status' => $response->status(), 'body' => $response->json()]]);
            }
        } catch (\Throwable $exception) {
            $message->update(['status' => 'failed', 'provider' => 'meta_cloud_api', 'provider_response' => ['error' => $exception->getMessage()]]);
        }

        return $message->fresh();
    }

    public function redirectUrl(): string
    {
        $phone = $this->phone();
        $message = $this->message();

        return sprintf('https://wa.me/%s?text=%s', $phone, rawurlencode($message));
    }

    public function redirect(Request $request): RedirectResponse
    {
        $url = $this->redirectUrl();
        $this->logClick($request);

        return redirect()->away($url);
    }

    public function logClick(Request $request): WhatsappClick
    {
        return WhatsappClick::create([
            'ip_address' => $this->cleanString($request->ip(), 45),
            'user_agent' => $this->cleanString($request->userAgent(), 2000),
            'referer' => $this->cleanString($request->headers->get('referer'), 2000),
            'accessed_url' => $this->cleanString($request->fullUrl(), 2000),
            'clicked_at' => now(),
        ]);
    }

    private function phone(): string
    {
        $phone = preg_replace('/\D+/', '', (string) config('whatsapp.phone', ''));

        if (! is_string($phone) || ! preg_match('/^\d{8,15}$/', $phone)) {
            throw new InvalidArgumentException('WhatsApp phone is not configured correctly.');
        }

        return $phone;
    }

    private function message(): string
    {
        $message = trim((string) config('whatsapp.message', ''));

        if ($message === '' || mb_strlen($message) > 500) {
            throw new InvalidArgumentException('WhatsApp message is not configured correctly.');
        }

        return $message;
    }

    private function cleanString(?string $value, int $limit): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim(strip_tags($value));

        return mb_substr($value, 0, $limit);
    }
}
