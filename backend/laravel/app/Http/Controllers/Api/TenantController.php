<?php

namespace App\Http\Controllers\Api;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TenantController extends ApiController
{
    public function index(Request $request)
    {
        return $this->ok(Tenant::latest()->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request)
    {
        $tenant = Tenant::create($this->validated($request));

        return $this->created($tenant);
    }

    public function update(Request $request, Tenant $tenant)
    {
        $tenant->update($this->validated($request, false));

        return $this->ok($tenant->fresh(), 'Tenant atualizado.');
    }

    private function validated(Request $request, bool $creating = true): array
    {
        $required = $creating ? 'required' : 'sometimes';

        return $request->validate([
            'name' => [$required, 'string', 'max:255'],
            'document' => ['nullable', 'string', 'max:32'],
            'domain' => ['nullable', 'string', 'max:255', Rule::unique('tenants')->ignore($request->route('tenant'))],
            'status' => ['nullable', Rule::in(['active', 'inactive', 'blocked'])],
        ]);
    }
}
