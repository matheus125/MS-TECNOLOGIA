<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SystemHealthController extends ApiController
{
    public function index(): JsonResponse
    {
        return $this->ok([
            'status' => 'ok',
            'database' => $this->check(fn () => DB::select('select 1')),
            'storage' => is_writable(storage_path()) ? 'ok' : 'error',
            'cache' => $this->check(fn () => Cache::put('health_check', now()->toISOString(), 10)),
            'queue' => config('queue.default'),
            'mail' => config('mail.default'),
            'app_version' => $this->version(),
            'server_time' => now()->toISOString(),
        ]);
    }

    private function check(callable $callback): string
    {
        try {
            $callback();
            return 'ok';
        } catch (\Throwable) {
            return 'error';
        }
    }

    private function version(): array
    {
        $path = base_path('../../version.json');
        return is_file($path) ? json_decode((string) file_get_contents($path), true) : ['version' => '0.1.0'];
    }
}
