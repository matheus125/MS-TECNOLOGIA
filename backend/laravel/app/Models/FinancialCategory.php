<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialCategory extends Model
{
    protected $fillable = ['tenant_id', 'name', 'description', 'status'];

    use \App\Models\Concerns\BelongsToTenant;
}
