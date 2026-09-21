<?php

namespace App\Http\Controllers\Api;

use App\Models\KnowledgeBaseArticle;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KnowledgeBaseArticleController extends ApiController
{
    public function index(Request $request)
    {
        $query = KnowledgeBaseArticle::query()->with('creator')->latest();

        if ($request->user()->role === 'cliente') {
            $query->where('status', 'published')->whereIn('visibility', ['public', 'client']);
        } elseif (! $request->user()->hasRole('admin', 'suporte')) {
            $query->where('status', 'published')->whereIn('visibility', ['public', 'client', 'internal']);
        }

        $query->when($request->filled('q'), function ($query) use ($request): void {
            $term = '%'.$request->string('q')->toString().'%';
            $query->where(fn ($query) => $query->where('title', 'like', $term)->orWhere('content', 'like', $term));
        });
        $query->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')));
        $query->when($request->filled('visibility'), fn ($query) => $query->where('visibility', $request->string('visibility')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        $data['created_by'] = $request->user()->id;
        $data['published_at'] = ($data['status'] ?? null) === 'published' ? now() : null;
        $article = KnowledgeBaseArticle::create($data);

        return $this->created($article);
    }

    public function show(Request $request, KnowledgeBaseArticle $knowledgeBaseArticle)
    {
        if ($request->user()->role === 'cliente') {
            abort_unless($knowledgeBaseArticle->status === 'published' && in_array($knowledgeBaseArticle->visibility, ['public', 'client'], true), 403, 'Acesso não autorizado.');
        }

        return $this->ok($knowledgeBaseArticle->load(['creator', 'tickets']));
    }

    public function update(Request $request, KnowledgeBaseArticle $knowledgeBaseArticle)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        $data = $this->validated($request, false);
        if (($data['status'] ?? null) === 'published' && ! $knowledgeBaseArticle->published_at) {
            $data['published_at'] = now();
        }
        $knowledgeBaseArticle->update($data);

        return $this->ok($knowledgeBaseArticle->fresh(), 'Artigo atualizado.');
    }

    public function attachTicket(Request $request, KnowledgeBaseArticle $knowledgeBaseArticle, SupportTicket $supportTicket)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        $knowledgeBaseArticle->tickets()->syncWithoutDetaching([$supportTicket->id]);

        return $this->ok(null, 'Artigo vinculado ao chamado.');
    }

    private function validated(Request $request, bool $creating = true): array
    {
        $required = $creating ? 'required' : 'sometimes';

        return $request->validate([
            'title' => [$required, 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('knowledge_base_articles')->ignore($request->route('knowledge_base_article'))],
            'content' => [$required, 'string'],
            'category' => ['nullable', 'string', 'max:120'],
            'visibility' => [$creating ? 'nullable' : 'sometimes', Rule::in(['public', 'client', 'internal'])],
            'status' => [$creating ? 'nullable' : 'sometimes', Rule::in(['draft', 'published', 'archived'])],
        ]);
    }
}
