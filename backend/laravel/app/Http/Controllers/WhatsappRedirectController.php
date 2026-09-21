<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\WhatsappService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class WhatsappRedirectController extends Controller
{
    public function __invoke(Request $request, WhatsappService $whatsapp): RedirectResponse
    {
        try {
            return $whatsapp->redirect($request);
        } catch (InvalidArgumentException) {
            abort(503, 'WhatsApp indisponível.');
        }
    }
}
