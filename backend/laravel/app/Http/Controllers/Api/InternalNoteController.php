<?php

namespace App\Http\Controllers\Api;

use App\Models\InternalNote;
use Illuminate\Http\Request;

class InternalNoteController extends ApiController
{
    public function index(Request $request)
    {
        abort_if($request->user()->role === 'cliente', 403, 'Acesso não autorizado.');
        $request->validate([
            'related_type' => ['required', 'string', 'max:120'],
            'related_id' => ['required', 'integer'],
        ]);

        return $this->ok(InternalNote::with('user')
            ->where('related_type', $request->string('related_type'))
            ->where('related_id', $request->integer('related_id'))
            ->latest()
            ->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request)
    {
        abort_if($request->user()->role === 'cliente', 403, 'Acesso não autorizado.');
        $data = $request->validate([
            'related_type' => ['required', 'string', 'max:120'],
            'related_id' => ['required', 'integer'],
            'note' => ['required', 'string'],
        ]);

        $note = InternalNote::create([...$data, 'tenant_id' => $request->user()->tenant_id, 'user_id' => $request->user()->id]);

        return $this->created($note->load('user'), 'Nota interna registrada.');
    }
}
