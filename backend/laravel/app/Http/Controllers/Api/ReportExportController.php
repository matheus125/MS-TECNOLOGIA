<?php

namespace App\Http\Controllers\Api;

use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Contract;
use App\Models\EmployeeTask;
use App\Models\Invoice;
use App\Models\JobApplication;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\PublicSupportRequest;
use App\Models\Quote;
use App\Models\ServiceProject;
use App\Models\SupportTicket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends ApiController
{
    public function clients(Request $request): StreamedResponse
    {
        return $this->csv('clientes', Client::query(), ['id', 'name', 'email', 'company_name', 'status', 'created_at'], $request);
    }

    public function tickets(Request $request): StreamedResponse
    {
        return $this->csv('chamados', SupportTicket::query(), ['id', 'title', 'priority', 'status', 'client_id', 'assigned_to', 'created_at'], $request);
    }

    public function invoices(Request $request): StreamedResponse
    {
        return $this->csv('faturas', Invoice::query(), ['id', 'number', 'client_id', 'amount', 'due_date', 'status', 'created_at'], $request);
    }

    public function payments(Request $request): StreamedResponse
    {
        return $this->csv('pagamentos', Payment::query(), ['id', 'invoice_id', 'client_id', 'amount', 'payment_date', 'status', 'created_at'], $request);
    }

    public function contracts(Request $request): StreamedResponse
    {
        return $this->csv('contratos', Contract::query(), ['id', 'title', 'contract_number', 'client_id', 'value', 'status', 'end_date'], $request);
    }

    public function services(Request $request): StreamedResponse
    {
        return $this->csv('servicos', ServiceProject::query(), ['id', 'title', 'client_id', 'type', 'status', 'monthly_value', 'contract_value'], $request);
    }

    public function tasks(Request $request): StreamedResponse
    {
        return $this->csv('tarefas', EmployeeTask::query(), ['id', 'employee_id', 'title', 'status', 'priority', 'due_date'], $request);
    }

    public function logs(Request $request): StreamedResponse
    {
        return $this->csv('logs', AuditLog::query(), ['id', 'user_id', 'module', 'action', 'ip_address', 'created_at'], $request);
    }

    public function leads(Request $request): StreamedResponse
    {
        return $this->csv('leads', Lead::query(), ['id', 'name', 'email', 'source', 'interest', 'status', 'assigned_to', 'created_at'], $request);
    }

    public function quotes(Request $request): StreamedResponse
    {
        return $this->csv('orcamentos', Quote::query(), ['id', 'quote_number', 'client_id', 'lead_id', 'total', 'status', 'valid_until', 'created_at'], $request);
    }

    public function publicSupportRequests(Request $request): StreamedResponse
    {
        return $this->csv('solicitacoes-suporte', PublicSupportRequest::query(), ['id', 'name', 'email', 'subject', 'status', 'converted_ticket_id', 'created_at'], $request);
    }

    public function jobApplications(Request $request): StreamedResponse
    {
        return $this->csv('candidaturas', JobApplication::query(), ['id', 'name', 'email', 'position', 'status', 'reviewed_by', 'created_at'], $request);
    }

    private function csv(string $name, Builder $query, array $columns, Request $request): StreamedResponse
    {
        $query->when($request->filled('status') && in_array('status', $columns, true), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('date_from')));
        $query->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('date_to')));

        return response()->streamDownload(function () use ($query, $columns): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns, ';');
            $query->orderBy('id')->chunk(500, function ($rows) use ($handle, $columns): void {
                foreach ($rows as $row) fputcsv($handle, array_map(fn ($column) => $row->{$column}, $columns), ';');
            });
            fclose($handle);
        }, $name.'-'.now()->format('YmdHis').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
