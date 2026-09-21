<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\QuoteItem\QuoteItemRequest;
use App\Models\Quote;
use App\Models\QuoteItem;

class QuoteItemController extends ApiController
{
    public function store(QuoteItemRequest $request, Quote $quote)
    {
        abort_if($quote->status === 'approved', 422, 'Orçamento aprovado não pode receber novos itens.');
        $data = $request->validated();
        $item = QuoteItem::create([
            ...$data,
            'quote_id' => $quote->id,
            'total_value' => (float) $data['quantity'] * (float) $data['unit_value'],
        ]);
        $quote->recalculate();

        return $this->created($item->load('quote'), 'Item adicionado.');
    }

    public function update(QuoteItemRequest $request, QuoteItem $quoteItem)
    {
        abort_if($quoteItem->quote->status === 'approved', 422, 'Orçamento aprovado não pode ser alterado.');
        $data = $request->validated();
        $quoteItem->update([
            ...$data,
            'total_value' => (float) $data['quantity'] * (float) $data['unit_value'],
        ]);
        $quoteItem->quote->recalculate();

        return $this->ok($quoteItem->fresh(), 'Item atualizado.');
    }

    public function destroy(QuoteItem $quoteItem)
    {
        $quote = $quoteItem->quote;
        abort_if($quote->status === 'approved', 422, 'Orçamento aprovado não pode ser alterado.');
        $quoteItem->delete();
        $quote->recalculate();

        return $this->ok(null, 'Item removido.');
    }
}
