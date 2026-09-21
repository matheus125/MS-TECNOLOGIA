<?php

namespace App\Http\Middleware;

use App\Models\UserConsent;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRequiredConsentsAccepted
{
    private array $required = ['terms_of_use', 'privacy_policy'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->hasRole('super_admin')) {
            return $next($request);
        }

        $accepted = UserConsent::where('user_id', $user->id)
            ->whereIn('type', $this->required)
            ->whereNotNull('accepted_at')
            ->whereNull('revoked_at')
            ->pluck('type')
            ->unique()
            ->values()
            ->all();

        if (array_diff($this->required, $accepted)) {
            abort(428, 'Aceite os termos obrigatórios para continuar.');
        }

        return $next($request);
    }
}
