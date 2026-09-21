<?php

namespace App\Services;

use App\Models\Client;
use App\Models\PrivacyRequest;
use Illuminate\Support\Facades\DB;

class PrivacyRequestService
{
    public function execute(PrivacyRequest $request, int $processorId): PrivacyRequest
    {
        return DB::transaction(function () use ($request, $processorId): PrivacyRequest {
            $locked = PrivacyRequest::query()->lockForUpdate()->findOrFail($request->id);
            abort_unless(in_array($locked->status, ['approved', 'in_execution'], true), 422, 'A solicitação precisa ser aprovada antes da execução.');
            $locked->update(['status' => 'in_execution', 'execution_at' => now(), 'processed_by' => $processorId]);

            $subject = $locked->user;
            $client = $locked->client_id ? Client::find($locked->client_id) : Client::where('user_id', $subject?->id)->first();
            if ($locked->type === 'data_deletion') {
                // Preserva contratos, registros financeiros, auditoria e backups;
                // os dados pessoais são anonimizados para cumprir retenção legal.
                if ($subject) $subject->update(['name' => 'Titular anonimizado #'.$subject->id, 'email' => 'anon-'.$subject->id.'@invalid.local', 'phone' => null]);
                if ($client) $client->update(['name' => 'Cliente anonimizado #'.$client->id, 'email' => null, 'phone' => null, 'document' => null, 'company_document' => null]);
            }
            $locked->update([
                'status' => 'completed', 'validated_at' => now(), 'completed_at' => now(),
                'evidence' => ['executed_at' => now()->toISOString(), 'mode' => $locked->type === 'data_deletion' ? 'anonymization' : 'request_processed'],
            ]);
            return $locked->fresh();
        });
    }
}
