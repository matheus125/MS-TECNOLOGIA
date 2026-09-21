<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Models\DigitalAcceptance;
use Illuminate\Http\Request;

class DigitalAcceptanceController extends ApiController
{
    public function index(Request $request)
    {
        $query = DigitalAcceptance::query()->with(['client', 'user'])->latest('accepted_at');
        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }
        $query->when($request->filled('related_type'), fn ($query) => $query->where('related_type', $request->string('related_type')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }
}
