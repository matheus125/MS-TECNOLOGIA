<?php

namespace App\Http\Controllers\Api;

use App\Models\UserConsent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserConsentController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = UserConsent::with('user:id,name,email')->latest();

        if (! $request->user()->hasRole('admin', 'super_admin')) {
            $query->where('user_id', $request->user()->id);
        }

        return $this->ok($query->paginate(20));
    }

    public function accept(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['terms_of_use', 'privacy_policy', 'marketing', 'cookies', 'data_processing'])],
            'version' => ['required', 'string', 'max:20'],
            'purpose' => ['nullable', 'string', 'max:160'],
        ]);

        $consent = UserConsent::create([
            ...$data,
            'user_id' => $request->user()->id,
            'tenant_id' => $request->user()->tenant_id,
            'purpose' => $data['purpose'] ?? $data['type'],
            'status' => 'accepted',
            'accepted_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return $this->created($consent, 'Consentimento registrado com sucesso.');
    }

    public function revoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['terms_of_use', 'privacy_policy', 'marketing', 'cookies', 'data_processing'])],
        ]);

        $consent = UserConsent::where('user_id', $request->user()->id)
            ->where('type', $data['type'])
            ->whereNull('revoked_at')
            ->latest()
            ->firstOrFail();

        $consent->update(['revoked_at' => now(), 'status' => 'revoked']);

        return $this->ok($consent, 'Consentimento revogado com sucesso.');
    }
}
