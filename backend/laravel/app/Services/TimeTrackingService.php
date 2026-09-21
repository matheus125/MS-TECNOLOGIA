<?php

namespace App\Services;

use App\Models\TimeEntry;

class TimeTrackingService
{
    public function register(array $data): TimeEntry
    {
        return TimeEntry::create([
            ...$data,
            'entry_at' => $data['entry_at'] ?? now(),
            'source' => $data['source'] ?? 'web',
        ]);
    }
}

