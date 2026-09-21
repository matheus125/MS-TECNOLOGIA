<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['tenant_id', 'key', 'value', 'type'])]
class TenantSetting extends Model { use \App\Models\Concerns\BelongsToTenant; }
