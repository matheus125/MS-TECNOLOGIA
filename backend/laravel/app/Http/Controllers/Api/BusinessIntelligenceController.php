<?php

namespace App\Http\Controllers\Api;

use App\Services\BusinessMetricsService;
use Illuminate\Http\Request;

class BusinessIntelligenceController extends ApiController
{
    public function __construct(private readonly BusinessMetricsService $metrics)
    {
    }

    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro'), 403, 'Acesso não autorizado.');

        return $this->ok($this->metrics->summary());
    }
}

