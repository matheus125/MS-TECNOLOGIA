<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Document\DocumentRequest;
use App\Models\Client;
use App\Models\Document;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends ApiController
{
    public function index(Request $request)
    {
        $query = Document::query()->with(['client', 'uploader'])->latest();

        if ($request->user()->role === 'cliente') {
            $query->where('visibility', 'client')
                ->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        } elseif ($request->user()->role === 'funcionario') {
            $query->whereIn('visibility', ['internal', 'employee']);
        } elseif (! in_array($request->user()->role, ['admin', 'compliance', 'super_admin'], true)) {
            $query->where('visibility', 'internal');
        }

        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('visibility'), fn ($query) => $query->where('visibility', $request->string('visibility')));
        $query->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')));
        $query->when($request->filled('expires_until'), fn ($query) => $query->whereDate('expires_at', '<=', $request->date('expires_until')));
        $query->when($request->filled('related_type'), fn ($query) => $query->where('related_type', $request->string('related_type')));
        $query->when($request->filled('related_id'), fn ($query) => $query->where('related_id', $request->integer('related_id')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(DocumentRequest $request)
    {
        $data = $request->validated();
        $data['uploaded_by'] = $request->user()->id;
        $data['visibility'] = $data['visibility'] ?? 'client';
        $data['category'] = $data['category'] ?? 'other';

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('documents', 'local');
            $data['file_type'] = $request->file('file')->getClientMimeType();
        }

        $document = Document::create($data);
        $this->audit($request, 'upload_document', 'documents', "Documento {$document->title} enviado.");

        if ($document->visibility === 'client' && $document->client?->user) {
            app(NotificationService::class)->notifyUser(
                $document->client->user,
                'Novo documento',
                "O documento {$document->title} foi enviado para você.",
                'info',
                'documents',
                $document,
            );
        }

        return $this->created($document->load(['client', 'uploader']));
    }

    public function show(Request $request, Document $document)
    {
        $this->authorizeDocument($request, $document);

        return $this->ok($document->load(['client', 'uploader']));
    }

    public function destroy(Request $request, Document $document)
    {
        abort_unless($request->user()->hasRole('super_admin', 'admin'), 403, 'Acesso não autorizado.');

        $document->delete();
        $this->audit($request, 'delete_document', 'documents', "Documento {$document->id} removido.");

        return $this->ok(null, 'Documento removido com sucesso.');
    }

    public function download(Request $request, Document $document)
    {
        $this->authorizeDocument($request, $document);
        $this->audit($request, 'download_document', 'documents', "Documento {$document->id} baixado.");

        abort_if(! $document->file_path || ! Storage::disk('local')->exists($document->file_path), 404, 'Arquivo não encontrado.');

        return Storage::disk('local')->download($document->file_path);
    }

    private function authorizeDocument(Request $request, Document $document): void
    {
        if ($request->user()->role === 'cliente') {
            abort_if($document->visibility !== 'client' || ! Client::where('user_id', $request->user()->id)->whereKey($document->client_id)->exists(), 403, 'Acesso não autorizado.');
        } elseif ($document->visibility === 'restricted' && ! $request->user()->hasRole('admin', 'compliance', 'super_admin')) {
            abort(403, 'Acesso não autorizado.');
        } elseif ($document->visibility === 'employee' && ! $request->user()->hasRole('admin', 'rh', 'funcionario')) {
            abort(403, 'Acesso não autorizado.');
        }
    }
}
