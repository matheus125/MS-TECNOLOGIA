<?php

declare(strict_types=1);

return [
    'driver' => env('WHATSAPP_DRIVER', 'manual'),
    'cloud_api_version' => env('WHATSAPP_CLOUD_API_VERSION', 'v20.0'),
    'cloud_api_token' => env('WHATSAPP_CLOUD_API_TOKEN'),
    'cloud_phone_number_id' => env('WHATSAPP_CLOUD_PHONE_NUMBER_ID'),
    'phone' => env('WHATSAPP_PHONE', '5592981678846'),
    'message' => env('WHATSAPP_MESSAGE', 'Olá, vim pelo site e quero mais informações.'),
];
