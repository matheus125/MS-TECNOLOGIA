<?php

namespace App\Http\Controllers\Api;

use App\Models\Contract;
use App\Models\GeneratedDocument;
use App\Models\Invoice;
use App\Models\Proposal;
use App\Models\Quote;
use App\Models\ServiceOrder;
use App\Models\Client;
use App\Services\PdfService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PdfGenerationController extends ApiController
{
    public function __construct(private readonly PdfService $pdf)
    {
    }

    public function contract(Request $request, Contract $contract)
    {
        return $this->generate($request, $contract, 'contract');
    }

    public function proposal(Request $request, Proposal $proposal)
    {
        return $this->generate($request, $proposal, 'proposal');
    }

    public function quote(Request $request, Quote $quote)
    {
        return $this->generate($request, $quote, 'quote');
    }

    public function invoice(Request $request, Invoice $invoice)
    {
        return $this->generate($request, $invoice, 'invoice');
    }

    public function serviceOrder(Request $request, ServiceOrder $serviceOrder)
    {
        return $this->generate($request, $serviceOrder, 'service_order');
    }

    public function download(Request $request, GeneratedDocument $generatedDocument)
    {
        abort_unless($request->user()->hasRole('admin', 'cliente', 'financeiro', 'suporte', 'funcionario'), 403, 'Acesso não autorizado.');
        if ($request->user()->role === 'cliente') {
            abort_unless($generatedDocument->client_id && Client::where('user_id', $request->user()->id)->whereKey($generatedDocument->client_id)->exists(), 403, 'Acesso não autorizado.');
        }

        return $this->pdf->download($generatedDocument);
    }

    private function generate(Request $request, Model $model, string $type)
    {
        abort_unless($request->user()->hasRole('admin', 'cliente', 'financeiro', 'suporte', 'funcionario'), 403, 'Acesso não autorizado.');

        $document = $this->pdf->generate($model, $type, $request->user()->id);
        $this->audit($request, 'generate_pdf', 'documents', "PDF {$type} gerado.", relatedType: $model::class, relatedId: $model->getKey());

        return $this->ok($document, 'PDF gerado com sucesso.');
    }
}
