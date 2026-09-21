<?php

namespace App\Http\Controllers\Api;

use App\Models\DocumentTemplate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DocumentTemplateController extends CrudApiController
{
    protected string $modelClass = DocumentTemplate::class;
    protected array $viewRoles = ['admin'];
    protected array $storeRoles = ['admin'];
    protected string $module = 'document_templates';

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['contract', 'proposal', 'quote', 'invoice', 'service_order', 'email'])],
            'description' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ];
    }

    protected function prepareStoreData(Request $request, array $data): array
    {
        return [...$data, 'created_by' => $request->user()->id];
    }
}

