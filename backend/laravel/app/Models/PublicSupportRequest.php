<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'email', 'phone', 'company_name', 'subject', 'message', 'status', 'converted_ticket_id'])]
class PublicSupportRequest extends Model
{
    public function convertedTicket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'converted_ticket_id');
    }
}
