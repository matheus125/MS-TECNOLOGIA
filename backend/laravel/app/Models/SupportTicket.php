<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'client_id', 'equipment_id', 'user_id', 'assigned_to', 'number', 'origin', 'title', 'description', 'priority', 'status', 'category', 'sla_id', 'first_response_at', 'due_response_at', 'due_resolution_at', 'sla_status', 'opened_at', 'closed_at'])]
class SupportTicket extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
            'first_response_at' => 'datetime',
            'due_response_at' => 'datetime',
            'due_resolution_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(ClientEquipment::class, 'equipment_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportTicketMessage::class, 'ticket_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(SupportTicketAttachment::class, 'ticket_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(SupportTicketStatusHistory::class, 'ticket_id');
    }

    public function sla(): BelongsTo
    {
        return $this->belongsTo(SupportSla::class);
    }

    public function articles(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(KnowledgeBaseArticle::class, 'knowledge_article_support_ticket');
    }
}
