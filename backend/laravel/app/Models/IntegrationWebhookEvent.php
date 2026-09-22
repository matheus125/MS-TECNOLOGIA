<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationWebhookEvent extends Model
{
    protected $fillable = ['tenant_id', 'provider', 'event_id', 'event_type', 'status', 'signature_valid', 'payload', 'received_at', 'processed_at', 'error'];

    protected function casts(): array { return ['signature_valid' => 'boolean', 'payload' => 'array', 'received_at' => 'datetime', 'processed_at' => 'datetime']; }
}
