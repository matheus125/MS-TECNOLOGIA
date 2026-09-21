<?php

namespace App\Http\Requests\SupportTicket;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupportTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'cliente', 'suporte', 'funcionario') ?? false;
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'client_id' => ['nullable', 'exists:clients,id'],
            'origin' => ['sometimes', Rule::in(['portal', 'interno', 'site', 'telefone', 'email', 'whatsapp', 'presencial', 'automacao', 'outro'])],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'title' => [$required, 'string', 'max:255'],
            'description' => [$required, 'string'],
            'priority' => [$this->isMethod('post') ? 'nullable' : 'sometimes', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'status' => [$this->isMethod('post') ? 'nullable' : 'sometimes', Rule::in(['open', 'in_progress', 'waiting_client', 'resolved', 'closed', 'cancelled'])],
            'category' => ['nullable', 'string', 'max:120'],
            'closed_at' => ['nullable', 'date'],
            'status_comment' => ['nullable', 'string', 'max:500'],
            'attachments.*' => ['nullable', 'file', 'max:20480', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,txt,zip'],
        ];
    }
}
