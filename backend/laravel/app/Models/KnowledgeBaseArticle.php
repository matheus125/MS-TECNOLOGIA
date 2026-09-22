<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class KnowledgeBaseArticle extends Model
{
    protected $fillable = ['title', 'slug', 'content', 'category', 'visibility', 'status', 'created_by', 'published_at'];

    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tickets(): BelongsToMany
    {
        return $this->belongsToMany(SupportTicket::class, 'knowledge_article_support_ticket');
    }
}
