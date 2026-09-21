<?php

use App\Http\Controllers\WhatsappRedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/wpp', WhatsappRedirectController::class)->name('whatsapp.redirect');
