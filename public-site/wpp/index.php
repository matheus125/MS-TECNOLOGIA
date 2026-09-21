<?php

$phone = getenv('WHATSAPP_PHONE') ?: '5592981678846';
$message = getenv('WHATSAPP_MESSAGE') ?: 'Olá, vim pelo site e quero mais informações.';
$whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $phone) . '?text=' . rawurlencode($message);

header('Location: ' . $whatsappUrl, true, 302);
exit;
