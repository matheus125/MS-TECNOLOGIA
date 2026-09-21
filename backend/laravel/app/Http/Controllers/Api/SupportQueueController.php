<?php

namespace App\Http\Controllers\Api;

use App\Models\SupportQueue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupportQueueController extends ApiController
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');

        $query = SupportQueue::with('ticket')->orderBy('position')->latest();
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('priority'), fn ($query) => $query->where('priority', $request->string('priority')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function start(Request $request, SupportQueue $supportQueue)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        DB::transaction(function () use ($supportQueue, $request): void {
            $locked = SupportQueue::lockForUpdate()->findOrFail($supportQueue->id);
            abort_if($locked->status !== 'waiting', 422, 'Entrada da fila já foi atendida.');
            $locked->update(['status' => 'in_service', 'assigned_to' => $request->user()->id, 'started_at' => now()]);
        });
        $supportQueue->refresh();

        return $this->ok($supportQueue, 'Atendimento iniciado.');
    }

    public function finish(Request $request, SupportQueue $supportQueue)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        DB::transaction(function () use ($supportQueue): void {
            $locked = SupportQueue::lockForUpdate()->findOrFail($supportQueue->id);
            abort_if($locked->status !== 'in_service', 422, 'Entrada da fila não está em atendimento.');
            $locked->update(['status' => 'finished', 'finished_at' => now()]);
        });
        $supportQueue->refresh();

        return $this->ok($supportQueue, 'Atendimento finalizado.');
    }
}
