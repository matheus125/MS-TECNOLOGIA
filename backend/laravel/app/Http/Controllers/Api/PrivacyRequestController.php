<?php

namespace App\Http\Controllers\Api;

use App\Models\PrivacyRequest;
use App\Services\PrivacyExportService;
use App\Services\PrivacyRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = PrivacyRequest::with('user:id,name,email')->latest();

        if (! $request->user()->hasRole('admin', 'compliance', 'super_admin')) {
            $query->where('user_id', $request->user()->id);
        }

        return $this->ok($query->paginate($request->integer('per_page', 15)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['data_access', 'data_correction', 'data_export', 'data_deletion', 'consent_revocation'])],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $privacyRequest = PrivacyRequest::create([
            ...$data,
            'user_id' => $request->user()->id,
            'tenant_id' => $request->user()->tenant_id,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        return $this->created($privacyRequest, 'Solicitação LGPD registrada com sucesso.');
    }

    public function update(Request $request, PrivacyRequest $privacyRequest): JsonResponse
    {
        abort_unless($request->user()->hasRole('admin', 'compliance', 'super_admin'), 403, 'Acesso não autorizado.');
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'identity_verified', 'in_review', 'approved', 'rejected'])],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        $allowed = ['pending' => ['identity_verified', 'rejected'], 'identity_verified' => ['in_review', 'rejected'], 'in_review' => ['approved', 'rejected'], 'approved' => [], 'rejected' => [], 'completed' => []];
        abort_unless(in_array($data['status'], $allowed[$privacyRequest->status] ?? [], true) || $data['status'] === $privacyRequest->status, 422, 'Transição da solicitação inválida.');
        $privacyRequest->update([
            ...$data,
            'identity_verified_at' => $data['status'] === 'identity_verified' ? now() : $privacyRequest->identity_verified_at,
            'analysis_at' => $data['status'] === 'in_review' ? now() : $privacyRequest->analysis_at,
        ]);

        return $this->ok($privacyRequest, 'Solicitação atualizada com sucesso.');
    }

    public function execute(Request $request, PrivacyRequest $privacyRequest, PrivacyRequestService $service): JsonResponse
    {
        abort_unless($request->user()->hasRole('admin', 'compliance', 'super_admin'), 403, 'Acesso não autorizado.');
        return $this->ok($service->execute($privacyRequest, $request->user()->id), 'Solicitação executada com evidência.');
    }

    public function export(Request $request, PrivacyRequest $privacyRequest, PrivacyExportService $exporter): JsonResponse
    {
        if (! $request->user()->hasRole('admin', 'compliance', 'super_admin') && $privacyRequest->user_id !== $request->user()->id) {
            abort(403, 'Acesso não autorizado.');
        }
        abort_unless(in_array($privacyRequest->status, ['approved', 'completed'], true), 422, 'A solicitação ainda não foi aprovada.');

        return $this->ok($exporter->exportFor($privacyRequest->user ?? $request->user(), $privacyRequest->client_id), 'Exportação gerada.');
    }
}
