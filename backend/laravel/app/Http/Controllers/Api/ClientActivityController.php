<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Models\ClientActivity;
use Illuminate\Http\Request;

class ClientActivityController extends ApiController
{
    public function index(Request $request, Client $client)
    {
        if ($request->user()->role === 'cliente') {
            abort_if($client->user_id !== $request->user()->id, 403, 'Acesso não autorizado.');
        }

        $query = ClientActivity::query()->with('user')->where('client_id', $client->id)->latest('created_at');
        if ($request->user()->role === 'cliente') {
            $query->whereIn('type', ['ticket', 'invoice', 'payment', 'contract', 'proposal', 'document', 'service']);
        }

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request, Client $client)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte', 'financeiro'), 403, 'Acesso não autorizado.');
        $data = $request->validate([
            'type' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'related_type' => ['nullable', 'string', 'max:120'],
            'related_id' => ['nullable', 'integer'],
        ]);

        $activity = ClientActivity::create([
            ...$data,
            'client_id' => $client->id,
            'user_id' => $request->user()->id,
            'type' => $data['type'] ?? 'note',
            'created_at' => now(),
        ]);

        return $this->created($activity);
    }
}
