<?php

namespace App\Http\Controllers\Api;

use App\Models\AutomationRule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AutomationRuleController extends CrudApiController
{
    protected string $modelClass = AutomationRule::class;
    protected array $viewRoles = ['admin'];
    protected array $storeRoles = ['admin'];
    protected string $module = 'automation_rules';

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'trigger' => ['required', 'string', 'max:120'],
            'conditions' => ['nullable', 'array'],
            'actions' => ['required'],
            'status' => ['nullable', 'in:active,inactive'],
        ];
    }

    protected function prepareStoreData(Request $request, array $data): array
    {
        if (is_string($data['actions'])) {
            $data['actions'] = json_decode($data['actions'], true) ?: [['action' => $data['actions']]];
        }

        return [...$data, 'created_by' => $request->user()->id];
    }

    protected function prepareUpdateData(Request $request, array $data, Model $model): array
    {
        if (isset($data['actions']) && is_string($data['actions'])) {
            $data['actions'] = json_decode($data['actions'], true) ?: [['action' => $data['actions']]];
        }

        return $data;
    }
}
