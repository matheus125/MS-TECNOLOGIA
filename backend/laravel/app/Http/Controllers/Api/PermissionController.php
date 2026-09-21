<?php

namespace App\Http\Controllers\Api;

use App\Models\Permission;
use App\Models\RolePermission;
use App\Models\UserPermission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermissionController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        return $this->ok([
            'permissions' => Permission::query()
                ->when($request->filled('module'), fn ($query) => $query->where('module', $request->module))
                ->orderBy('module')
                ->orderBy('name')
                ->paginate($request->integer('per_page', 50)),
            'role_permissions' => RolePermission::all(),
            'user_permissions' => UserPermission::all(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:permissions,name'],
            'module' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        return $this->created(Permission::create($data), 'Permissão criada com sucesso.');
    }

    public function update(Request $request, Permission $permission): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('permissions', 'name')->ignore($permission)],
            'module' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $permission->update($data);

        return $this->ok($permission, 'Permissão atualizada com sucesso.');
    }
}
