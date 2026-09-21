<?php

namespace App\Http\Controllers\Api;

use App\Models\ReminderLog;
use App\Services\ReminderService;
use Illuminate\Http\Request;

class ReminderController extends ApiController
{
    public function __construct(private readonly ReminderService $reminders)
    {
    }

    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro'), 403, 'Acesso não autorizado.');

        return $this->ok(ReminderLog::latest()->paginate($request->integer('per_page', 20)));
    }

    public function run(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro'), 403, 'Acesso não autorizado.');

        return $this->ok(['created' => $this->reminders->createDueReminders()], 'Lembretes processados.');
    }
}

