<?php

namespace App\Services;

use App\Models\EmployeeBenefit;

class PayrollCalculationService
{
    public function values(int $employeeId, array $data): array
    {
        $benefits = EmployeeBenefit::where('employee_id', $employeeId)->where('status', 'active')->sum('amount');
        $base = (float) ($data['base_salary'] ?? 0);
        $discounts = (float) ($data['discounts_total'] ?? 0);
        $overtime = (float) ($data['overtime_total'] ?? 0);

        return [
            ...$data,
            'benefits_total' => $data['benefits_total'] ?? $benefits,
            'net_salary' => $base + (float) ($data['benefits_total'] ?? $benefits) + $overtime - $discounts,
        ];
    }
}

