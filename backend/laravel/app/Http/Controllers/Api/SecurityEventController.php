<?php

namespace App\Http\Controllers\Api;

use App\Models\SecurityEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SecurityEventController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $events = SecurityEvent::with('user:id,name,email')
            ->when($request->filled('severity'), fn ($query) => $query->where('severity', $request->severity))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->type))
            ->when($request->filled('user_id'), fn ($query) => $query->where('user_id', $request->user_id))
            ->when($request->filled('ip_address'), fn ($query) => $query->where('ip_address', $request->ip_address))
            ->latest()
            ->paginate($request->integer('per_page', 25));

        return $this->ok($events);
    }

    public function export(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['id', 'user_id', 'type', 'severity', 'ip_address', 'description', 'created_at']);
            SecurityEvent::orderBy('id')->chunk(200, function ($events) use ($handle): void {
                foreach ($events as $event) {
                    fputcsv($handle, $event->only(['id', 'user_id', 'type', 'severity', 'ip_address', 'description', 'created_at']));
                }
            });
            fclose($handle);
        }, 'security-events.csv');
    }
}
