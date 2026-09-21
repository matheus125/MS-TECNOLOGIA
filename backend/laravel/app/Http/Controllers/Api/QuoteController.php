<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Quote\QuoteRequest;
use App\Models\Client;
use App\Models\DigitalAcceptance;
use App\Models\Quote;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\StatusTransitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuoteController extends ApiController
{
    public function index(Request $request)
    {
        $query = Quote::query()->with(['client', 'lead', 'creator'])->latest();
        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('lead_id'), fn ($query) => $query->where('lead_id', $request->integer('lead_id')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(QuoteRequest $request)
    {
        abort_unless($request->user()->hasRole('admin', 'comercial'), 403, 'Acesso não autorizado.');
        $quote = Quote::create([
            ...$request->validated(),
            'quote_number' => $request->input('quote_number') ?: 'ORC-'.now()->format('YmdHis'),
            'status' => 'draft',
            'created_by' => $request->user()->id,
        ]);
        $this->audit($request, 'create_quote', 'commercial', "Orçamento {$quote->quote_number} criado.");

        return $this->created($quote->load(['client', 'lead']));
    }

    public function show(Request $request, Quote $quote)
    {
        $this->authorizeQuote($request, $quote);

        return $this->ok($quote->load(['client', 'lead', 'items', 'creator']));
    }

    public function update(QuoteRequest $request, Quote $quote)
    {
        abort_unless($request->user()->hasRole('admin', 'comercial'), 403, 'Acesso não autorizado.');
        $this->authorizeQuote($request, $quote);
        abort_if($quote->status === 'approved', 422, 'Orçamento aprovado não pode ser alterado.');
        $data = $request->validated();
        if (isset($data['status'])) app(StatusTransitionService::class)->assert('quote', $quote->status, $data['status']);
        DB::transaction(function () use ($quote, $data): void {
            $locked = Quote::whereKey($quote->id)->lockForUpdate()->firstOrFail();
            abort_if($locked->status === 'approved', 422, 'Orçamento aprovado não pode ser alterado.');
            $locked->update($data);
        });
        $quote->refresh();
        $quote->recalculate();
        $this->audit($request, 'update_quote', 'commercial', "Orçamento {$quote->quote_number} atualizado.");

        return $this->ok($quote->fresh(['items']), 'Orçamento atualizado.');
    }

    public function send(Request $request, Quote $quote)
    {
        abort_unless($request->user()->hasRole('admin', 'comercial'), 403, 'Acesso não autorizado.');
        DB::transaction(function () use ($quote): void {
            $locked = Quote::whereKey($quote->id)->lockForUpdate()->firstOrFail();
            app(StatusTransitionService::class)->assert('quote', $locked->status, 'sent');
            $locked->update(['status' => 'sent']);
        });
        $quote->refresh();
        $this->audit($request, 'send_quote', 'commercial', "Orçamento {$quote->id} enviado.", null, $quote->toArray(), 'quote', $quote->id);
        if ($quote->client?->user_id) {
            $user = User::find($quote->client->user_id);

            if ($user) {
                app(NotificationService::class)->notifyUser(
                    $user,
                    'Novo orçamento',
                    "O orçamento {$quote->quote_number} está disponível para análise.",
                    'financial',
                    'quotes',
                    $quote,
                );
            }
        }

        return $this->ok($quote, 'Orçamento enviado.');
    }

    public function approve(Request $request, Quote $quote)
    {
        $this->authorizeQuote($request, $quote);
        $acceptance = DB::transaction(function () use ($quote, $request) {
            $locked = Quote::whereKey($quote->id)->lockForUpdate()->firstOrFail();
            abort_if($locked->status === 'approved', 422, 'Orçamento já aprovado.');
            app(StatusTransitionService::class)->assert('quote', $locked->status, 'approved');
            $locked->update(['status' => 'approved', 'approved_at' => now()]);
            $quote->refresh();
            return $this->accept($request, $quote, 'quote');
        });
        $this->audit($request, 'approve_quote', 'commercial', "Orçamento {$quote->id} aprovado.", null, $quote->fresh()->toArray(), 'quote', $quote->id);
        app(NotificationService::class)->notifyRoles(
            ['admin', 'comercial'],
            'Orçamento aprovado',
            "O orçamento {$quote->quote_number} foi aprovado.",
            'success',
            'quotes',
            $quote,
            $quote->client?->user?->tenant_id,
        );

        return $this->ok(['quote' => $quote, 'acceptance' => $acceptance], 'Orçamento aprovado.');
    }

    public function reject(Request $request, Quote $quote)
    {
        $this->authorizeQuote($request, $quote);
        DB::transaction(function () use ($quote): void {
            $locked = Quote::whereKey($quote->id)->lockForUpdate()->firstOrFail();
            app(StatusTransitionService::class)->assert('quote', $locked->status, 'rejected');
            $locked->update(['status' => 'rejected', 'rejected_at' => now()]);
        });
        $quote->refresh();
        $this->audit($request, 'reject_quote', 'commercial', "Orçamento {$quote->id} rejeitado.", null, $quote->toArray(), 'quote', $quote->id);

        return $this->ok($quote, 'Orçamento rejeitado.');
    }

    private function authorizeQuote(Request $request, Quote $quote): void
    {
        abort_if(! $request->user()->hasRole('super_admin') && (int) $quote->tenant_id !== (int) $request->user()->tenant_id, 403, 'Acesso não autorizado.');
        if ($request->user()->role === 'cliente') {
            abort_if(! Client::where('user_id', $request->user()->id)->whereKey($quote->client_id)->exists(), 403, 'Acesso não autorizado.');
        }
    }

    private function accept(Request $request, Quote $quote, string $type): DigitalAcceptance
    {
        $client = $quote->client;

        return DigitalAcceptance::firstOrCreate(
            ['related_type' => $type, 'related_id' => $quote->id, 'version' => 1, 'accepted_email' => $request->input('accepted_email', $request->user()->email)],
            [
                'user_id' => $request->user()->id,
                'client_id' => $client?->id,
                'accepted_name' => $request->input('accepted_name', $request->user()->name),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'accepted_at' => now(),
                'source' => 'portal',
            ]
        );
    }
}
