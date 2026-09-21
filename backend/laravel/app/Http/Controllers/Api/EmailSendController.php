<?php

namespace App\Http\Controllers\Api;

use App\Models\Contract;
use App\Models\EmailLog;
use App\Models\Invoice;
use App\Models\Proposal;
use App\Models\Quote;
use App\Models\ServiceOrder;
use App\Services\EmailService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class EmailSendController extends ApiController
{
    public function __construct(private readonly EmailService $email)
    {
    }

    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin'), 403, 'Acesso não autorizado.');

        return $this->ok(EmailLog::latest()->paginate($request->integer('per_page', 20)));
    }

    public function invoice(Request $request, Invoice $invoice)
    {
        return $this->send($request, $invoice, 'Fatura '.$invoice->number);
    }

    public function quote(Request $request, Quote $quote)
    {
        return $this->send($request, $quote, 'Orçamento '.$quote->quote_number);
    }

    public function contract(Request $request, Contract $contract)
    {
        return $this->send($request, $contract, 'Contrato '.$contract->contract_number);
    }

    public function proposal(Request $request, Proposal $proposal)
    {
        return $this->send($request, $proposal, 'Proposta '.$proposal->proposal_number);
    }

    public function serviceOrder(Request $request, ServiceOrder $serviceOrder)
    {
        return $this->send($request, $serviceOrder, 'Ordem de serviço '.$serviceOrder->number);
    }

    private function send(Request $request, Model $model, string $subject)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro', 'suporte'), 403, 'Acesso não autorizado.');

        $recipient = $request->string('email')->toString() ?: ($model->client?->email ?? null);
        abort_unless($recipient, 422, 'Destinatário não informado.');

        $log = $this->email->sendModel($model, $recipient, $subject, 'Olá, segue comunicação da MS-TECNOLOGIA referente a '.$subject.'.');
        $this->audit($request, 'send_email', 'communication', "Email enviado para {$recipient}.", relatedType: $model::class, relatedId: $model->getKey());

        return $this->ok($log, 'Envio processado.');
    }
}

