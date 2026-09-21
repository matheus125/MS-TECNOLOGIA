<?php

namespace App\Http\Controllers\Api;

use App\Services\DreService;
use Illuminate\Http\Request;

class DreController extends ApiController
{
    public function __construct(private readonly DreService $dre)
    {
    }

    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro'), 403, 'Acesso não autorizado.');

        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'regime' => ['nullable', 'in:accrual,cash'],
        ]);

        return $this->ok($this->dre->calculate($data['from'] ?? null, $data['to'] ?? null, $data['regime'] ?? 'accrual'));
    }
}
