<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tenant_id', 'provider', 'event_id', 'event_type', 'status', 'signature_valid', 'payload', 'received_at', 'processed_at', 'error'])]
class IntegrationWebhookEvent extends Model
{
    protected function casts(): array { return ['signature_valid' => 'boolean', 'payload' => 'array', 'received_at' => 'datetime', 'processed_at' => 'datetime']; }
}
