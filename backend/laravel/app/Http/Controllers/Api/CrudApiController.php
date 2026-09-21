<?php

namespace App\Http\Controllers\Api;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

abstract class CrudApiController extends ApiController
{
    protected string $modelClass;

    protected array $indexWith = [];

    protected array $storeRoles = ['admin'];

    protected array $viewRoles = ['admin'];

    protected string $module = 'system';

    public function index(Request $request)
    {
        $this->authorizeRoles($request, $this->viewRoles);

        $query = $this->modelClass::query()->latest();
        $query->when($this->indexWith !== [], fn ($query) => $query->with($this->indexWith));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')));
        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('employee_id'), fn ($query) => $query->where('employee_id', $request->integer('employee_id')));
        $query->when($request->filled('q'), function ($query) use ($request): void {
            $value = '%'.$request->string('q').'%';
            $table = (new $this->modelClass)->getTable();
            $columns = array_filter(
                ['name', 'title', 'description', 'subject', 'message'],
                fn (string $column): bool => Schema::hasColumn($table, $column)
            );

            if ($columns === []) {
                return;
            }

            $query->where(function ($query) use ($value): void {
                foreach (array_filter(
                    ['name', 'title', 'description', 'subject', 'message'],
                    fn (string $column): bool => Schema::hasColumn((new $this->modelClass)->getTable(), $column)
                ) as $column) {
                    $query->orWhere($column, 'like', $value);
                }
            });
        });

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request)
    {
        $this->authorizeRoles($request, $this->storeRoles);

        $data = $request->validate($this->rules($request));
        $data = $this->prepareStoreData($request, $data);
        $model = $this->modelClass::create($data);

        $this->audit($request, 'create_'.$this->module, $this->module, 'Registro criado.', null, $model->toArray(), $model::class, $model->getKey());

        return $this->created($model);
    }

    public function show(Request $request, int|string $id)
    {
        $this->authorizeRoles($request, $this->viewRoles);

        $query = $this->modelClass::query();
        $query->when($this->indexWith !== [], fn ($query) => $query->with($this->indexWith));

        return $this->ok($query->findOrFail($id));
    }

    public function update(Request $request, int|string $id)
    {
        $this->authorizeRoles($request, $this->storeRoles);

        $model = $this->modelClass::findOrFail($id);
        $old = $model->toArray();
        $data = $request->validate($this->rules($request, $model));
        $model->update($this->prepareUpdateData($request, $data, $model));

        $this->audit($request, 'update_'.$this->module, $this->module, 'Registro atualizado.', $old, $model->fresh()->toArray(), $model::class, $model->getKey());

        return $this->ok($model->fresh(), 'Registro atualizado.');
    }

    public function destroy(Request $request, int|string $id)
    {
        $this->authorizeRoles($request, $this->storeRoles);

        $model = $this->modelClass::findOrFail($id);
        if (array_key_exists('status', $model->getAttributes())) {
            $model->update(['status' => 'inactive']);
        } else {
            $model->delete();
        }

        $this->audit($request, 'delete_'.$this->module, $this->module, 'Registro removido/inativado.', relatedType: $model::class, relatedId: $model->getKey(), severity: 'warning');

        return $this->ok($model->fresh(), 'Registro removido.');
    }

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'title' => ['sometimes', 'nullable', 'string', 'max:255'],
            'subject' => ['sometimes', 'nullable', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'message' => ['sometimes', 'nullable', 'string'],
            'content' => ['sometimes', 'nullable', 'string'],
            'type' => ['sometimes', 'nullable', 'string', 'max:80'],
            'status' => ['sometimes', 'nullable', 'string', 'max:80'],
            'client_id' => ['sometimes', 'nullable', 'integer'],
            'employee_id' => ['sometimes', 'nullable', 'integer'],
            'user_id' => ['sometimes', 'nullable', 'integer'],
            'amount' => ['sometimes', 'nullable', 'numeric'],
            'value' => ['sometimes', 'nullable', 'numeric'],
            'target_value' => ['sometimes', 'nullable', 'numeric'],
            'current_value' => ['sometimes', 'nullable', 'numeric'],
            'start_date' => ['sometimes', 'nullable', 'date'],
            'end_date' => ['sometimes', 'nullable', 'date'],
            'due_date' => ['sometimes', 'nullable', 'date'],
            'flow_date' => ['sometimes', 'nullable', 'date'],
            'reference_month' => ['sometimes', 'nullable', 'date'],
            'rating' => ['sometimes', 'nullable', 'integer', 'between:1,5'],
            'direction' => ['sometimes', 'nullable', Rule::in(['inbound', 'outbound'])],
        ];
    }

    protected function prepareStoreData(Request $request, array $data): array
    {
        return $data;
    }

    protected function prepareUpdateData(Request $request, array $data, Model $model): array
    {
        return $data;
    }

    protected function authorizeRoles(Request $request, array $roles): void
    {
        abort_unless($request->user()?->hasRole(...$roles), 403, 'Acesso não autorizado.');
    }
}
