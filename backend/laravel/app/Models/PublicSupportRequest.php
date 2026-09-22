<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicSupportRequest extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'company_name', 'subject', 'message', 'status', 'converted_ticket_id'];

    public function convertedTicket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'converted_ticket_id');
    }
}
