<?php

namespace App\Http\Controllers\Api;

use App\Models\AutomationLog;
use Illuminate\Http\Request;

class AutomationLogController extends ApiController
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin'), 403, 'Acesso não autorizado.');

        return $this->ok(AutomationLog::latest()->paginate($request->integer('per_page', 20)));
    }
}

