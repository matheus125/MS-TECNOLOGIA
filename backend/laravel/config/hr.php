<?php

declare(strict_types=1);

return [
    // A folha permanece administrativa até que os parâmetros legais e
    // contábeis da empresa sejam formalmente cadastrados e homologados.
    'official_calculation_enabled' => env('HR_OFFICIAL_CALCULATION_ENABLED', false),
    'jurisdiction' => env('HR_JURISDICTION', 'BR'),
    'accounting_regime' => env('HR_ACCOUNTING_REGIME'),
    'weekly_hours' => env('HR_WEEKLY_HOURS'),
    'vacation_accrual_days' => env('HR_VACATION_ACCRUAL_DAYS'),
    'overtime_multiplier' => env('HR_OVERTIME_MULTIPLIER'),
    'social_contributions_profile' => env('HR_SOCIAL_CONTRIBUTIONS_PROFILE'),
];
