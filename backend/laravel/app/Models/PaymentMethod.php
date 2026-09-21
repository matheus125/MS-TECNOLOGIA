<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tenant_id', 'name', 'description', 'status'])]
class PaymentMethod extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
}
