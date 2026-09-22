<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelpArticle extends Model {
    protected $fillable = ['title', 'slug', 'module', 'content', 'role', 'status'];
}
