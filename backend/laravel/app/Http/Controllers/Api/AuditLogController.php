<?php

namespace App\Http\Controllers\Api;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends ApiController
{
    public function index(Request $request)
    {
        $query = AuditLog::query()->with('user')->latest('created_at');

        $query->when($request->filled('user_id'), fn ($query) => $query->where('user_id', $request->integer('user_id')));
        $query->when($request->filled('module'), fn ($query) => $query->where('module', $request->string('module')));
        $query->when($request->filled('action'), fn ($query) => $query->where('action', $request->string('action')));
        $query->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('date_from')));
        $query->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('date_to')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }
}
