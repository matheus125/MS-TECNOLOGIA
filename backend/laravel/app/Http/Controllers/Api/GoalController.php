<?php

namespace App\Http\Controllers\Api;

use App\Models\Goal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Services\GoalActualMetricsService;

class GoalController extends CrudApiController
{
    protected string $modelClass = Goal::class;
    protected array $viewRoles = ['admin', 'financeiro', 'funcionario', 'suporte'];
    protected array $storeRoles = ['admin', 'financeiro'];
    protected string $module = 'goals';

    public function index(Request $request)
    {
        $this->authorizeRoles($request, $this->viewRoles);

        $query = Goal::query()->latest()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'));
        $goals = $query->paginate($request->integer('per_page', 20));
        $metrics = app(GoalActualMetricsService::class);
        $goals->getCollection()->transform(function (Goal $goal) use ($metrics): Goal {
            $actual = $metrics->actual($goal);
            $goal->setAttribute('actual', $actual['value']);
            $goal->setAttribute('actual_metric', $actual);
            $goal->setAttribute('metric_status', $actual['value'] !== null && (float) $actual['value'] >= (float) $goal->target_value ? 'achieved' : ($goal->status ?? 'active'));

            return $goal;
        });

        return $this->ok($goals);
    }

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'user_id' => ['nullable', 'exists:users,id'],
            'type' => ['required', Rule::in(['sales', 'support', 'financial', 'operational'])],
            'title' => ['required', 'string', 'max:255'],
            'target_value' => ['required', 'numeric', 'min:0'],
            'current_value' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'status' => ['nullable', Rule::in(['active', 'completed', 'expired', 'cancelled'])],
        ];
    }
}
