<?php

namespace App\Http\Controllers\Api;

use App\Models\AuditLog;
use App\Models\JobApplication;
use App\Models\Lead;
use App\Models\PublicSupportRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PublicFormController extends ApiController
{
    public function contact(Request $request)
    {
        $data = $this->validateLead($request, ['interest' => 'Contato pelo site', 'source' => 'contact']);
        $lead = $this->storeLead($request, $data);

        app(\App\Services\SiteAnalytics\Collector::class)->conversion($request, 'contact_submit', $lead->id);

        return $this->created(['received' => true], 'Contato recebido com sucesso.');
    }

    public function quoteRequest(Request $request)
    {
        $data = $this->validateLead($request, ['interest' => 'Solicitação de orçamento', 'source' => 'quote_request']);
        $lead = $this->storeLead($request, $data);

        app(\App\Services\SiteAnalytics\Collector::class)->conversion($request, 'quote_submit', $lead->id);

        return $this->created(['received' => true], 'Solicitação de orçamento recebida.');
    }

    public function supportRequest(Request $request)
    {
        $this->rejectSpam($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);
        $data = $this->sanitize($data);

        $duplicate = PublicSupportRequest::where('email', $data['email'])
            ->where('subject', $data['subject'])
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages(['email' => 'Recebemos uma solicitação parecida há poucos minutos.']);
        }

        $support = PublicSupportRequest::create($data);
        $this->publicLog($request, 'public_support_request', 'support', "Solicitação pública {$support->id} recebida.");

        app(\App\Services\SiteAnalytics\Collector::class)->conversion($request, 'support_submit', $support->id);

        return $this->created(['received' => true], 'Solicitação de suporte recebida.');
    }

    public function jobApplication(Request $request)
    {
        $this->rejectSpam($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'position' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:5000'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);
        $data = $this->sanitize($data);

        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('job-applications', 'local');
        }
        unset($data['resume']);

        $application = JobApplication::create($data);
        $this->publicLog($request, 'public_job_application', 'hr', "Candidatura {$application->id} recebida.");

        return $this->created(['received' => true], 'Candidatura recebida com sucesso.');
    }

    private function validateLead(Request $request, array $defaults): array
    {
        $this->rejectSpam($request);

        $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'phone' => ['nullable', 'string', 'max:30'],
                'company_name' => ['nullable', 'string', 'max:255'],
                'document' => ['nullable', 'string', 'max:50'],
                'interest' => ['nullable', 'string', 'max:255'],
                'message' => ['required', 'string', 'max:5000'],
        ]);
        $validated = array_map(fn ($value) => is_string($value) ? trim(strip_tags($value)) : $value, $validated);
        return [...$validated, ...$defaults, 'source' => 'site'];
    }

    private function storeLead(Request $request, array $data): Lead
    {
        $duplicate = Lead::where('email', $data['email'])
            ->where('source', $data['source'])
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages(['email' => 'Recebemos uma solicitação parecida há poucos minutos.']);
        }

        $lead = Lead::create($data);
        $this->publicLog($request, 'public_lead', 'commercial', "Lead {$lead->id} recebido pelo site.");

        return $lead;
    }

    private function rejectSpam(Request $request): void
    {
        if ($request->filled('website')) {
            throw ValidationException::withMessages(['website' => 'Envio recusado.']);
        }
    }

    private function sanitize(array $data): array
    {
        return array_map(fn ($value) => is_string($value) ? trim(strip_tags($value)) : $value, $data);
    }

    private function publicLog(Request $request, string $action, string $module, string $description): void
    {
        AuditLog::create([
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'severity' => 'info',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request_id' => $request->attributes->get('request_id', $request->header('X-Request-Id')),
            'created_at' => now(),
        ]);
    }
}
