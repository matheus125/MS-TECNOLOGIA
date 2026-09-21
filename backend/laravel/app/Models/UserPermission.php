<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'permission_id', 'allowed'])]
class UserPermission extends Model
{
    protected function casts(): array
    {
        return ['allowed' => 'boolean'];
    }
}
