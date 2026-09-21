<?php

namespace App\Http\Controllers\Api;

use App\Models\SupportSla;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupportSlaController extends ApiController
{
    public function index(Request $request)
    {
        $query = SupportSla::query()->latest();
        $query->when($request->filled('priority'), fn ($query) => $query->where('priority', $request->string('priority')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request)
    {
        $sla = SupportSla::create($this->validated($request));
        $this->audit($request, 'create_sla', 'support', "SLA {$sla->name} criado.", severity: 'info', relatedType: 'support_sla', relatedId: $sla->id);

        return $this->created($sla);
    }

    public function show(SupportSla $supportSla)
    {
        return $this->ok($supportSla);
    }

    public function update(Request $request, SupportSla $supportSla)
    {
        $old = $supportSla->toArray();
        $supportSla->update($this->validated($request, false));
        $this->audit($request, 'update_sla', 'support', "SLA {$supportSla->id} atualizado.", $old, $supportSla->fresh()->toArray(), 'support_sla', $supportSla->id);

        return $this->ok($supportSla->fresh(), 'SLA atualizado.');
    }

    public function destroy(Request $request, SupportSla $supportSla)
    {
        $supportSla->update(['status' => 'inactive']);

        return $this->ok($supportSla, 'SLA inativado.');
    }

    private function validated(Request $request, bool $creating = true): array
    {
        $required = $creating ? 'required' : 'sometimes';

        return $request->validate([
            'name' => [$required, 'string', 'max:120'],
            'priority' => [$required, Rule::in(['low', 'medium', 'high', 'urgent'])],
            'response_time_minutes' => [$required, 'integer', 'min:1'],
            'resolution_time_minutes' => [$required, 'integer', 'min:1'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);
    }
}
