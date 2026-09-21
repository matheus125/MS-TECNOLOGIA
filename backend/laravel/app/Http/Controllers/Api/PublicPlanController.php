<?php

namespace App\Http\Controllers\Api;

use App\Models\Plan;
use Illuminate\Http\JsonResponse;

class PublicPlanController extends ApiController
{
    public function index(): JsonResponse
    {
        return $this->ok(Plan::where('status', 'active')->orderBy('price')->get());
    }
}
