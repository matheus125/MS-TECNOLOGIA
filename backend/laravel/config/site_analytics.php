<?php

return [
    'enabled' => env('SITE_ANALYTICS_ENABLED', false),
    // Explicit MS tenant, never inferred from the first active customer.
    'internal_tenant_id' => env('SITE_ANALYTICS_INTERNAL_TENANT_ID'),
    'session_timeout' => max(1, min(1440, (int) env('SITE_ANALYTICS_SESSION_TIMEOUT', 30))),
    'raw_retention_days' => max(1, min(365, (int) env('SITE_ANALYTICS_RAW_RETENTION_DAYS', 90))),
    'aggregate_retention_days' => max(1, min(3650, (int) env('SITE_ANALYTICS_AGGREGATE_RETENTION_DAYS', 400))),
    'exclude_bots' => env('SITE_ANALYTICS_EXCLUDE_BOTS', true),
    'rate_limit' => max(1, (int) env('SITE_ANALYTICS_RATE_LIMIT', 120)),
    'cache_seconds' => 300,
    'paths' => ['/', '/index.html', '/index.php', '/sobre.html', '/servicos.html', '/contato.html', '/planos.html', '/politica-privacidade.html', '/politica-de-cookies.html', '/politica-de-cookies/', '/termos-de-uso.html'],
    'ctas' => ['site_quote_1', 'site_quote_2', 'site_whatsapp_1', 'site_whatsapp_2', 'site_whatsapp_3', 'site_whatsapp_4', 'site_whatsapp_5', 'site_login_1', 'site_login_2'],
    'services' => ['desenvolvimento-web', 'consultoria', 'automacao-processos', 'solucoes-sob-medida'],
];
