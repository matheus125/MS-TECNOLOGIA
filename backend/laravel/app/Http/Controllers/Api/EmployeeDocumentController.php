<?php

namespace App\Http\Controllers\Api;

use App\Models\EmployeeDocument;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Employee;

class EmployeeDocumentController extends CrudApiController
{
    protected string $modelClass = EmployeeDocument::class;
    protected array $viewRoles = ['admin', 'funcionario'];
    protected array $storeRoles = ['admin'];
    protected string $module = 'employee_documents';

    public function index(Request $request)
    {
        $this->authorizeRoles($request, $this->viewRoles);
        $query = EmployeeDocument::query()->latest();
        if ($request->user()->role === 'funcionario') {
            $query->whereIn('employee_id', Employee::where('user_id', $request->user()->id)->pluck('id'));
        }
        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['nullable', Rule::in(['contract', 'identity', 'certificate', 'medical', 'benefit', 'other'])],
            'expires_at' => ['nullable', 'date'],
        ];
    }
}
