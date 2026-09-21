<?php

namespace App\Http\Controllers\Api;

use App\Models\FinancialHistory;
use Illuminate\Http\Request;

class FinancialHistoryController extends ApiController
{
    public function index(Request $request)
    {
        $query = FinancialHistory::query()->with(['invoice', 'payment', 'user'])->latest('created_at');
        $query->when($request->filled('invoice_id'), fn ($query) => $query->where('invoice_id', $request->integer('invoice_id')));
        $query->when($request->filled('payment_id'), fn ($query) => $query->where('payment_id', $request->integer('payment_id')));
        $query->when($request->filled('action'), fn ($query) => $query->where('action', $request->string('action')));
        $query->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('date_from')));
        $query->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('date_to')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }
}
