<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Company General Settings
    |--------------------------------------------------------------------------
    |
    | These settings define the basic parameters for the organization such
    | as company name, currency, and fiscal year boundaries.
    |
    */
    'company_name' => env('HRM_COMPANY_NAME', 'Antigravity Enterprise HRM'),
    'currency_symbol' => env('HRM_CURRENCY_SYMBOL', '$'),
    'currency_code' => env('HRM_CURRENCY_CODE', 'USD'),
    'fiscal_year_start_month' => env('HRM_FISCAL_YEAR_START', 1), // 1 = January, 4 = April, etc.

    /*
    |--------------------------------------------------------------------------
    | Working Hours & Attendance Rules
    |--------------------------------------------------------------------------
    |
    | Default shift timing and calculation thresholds for late arrival,
    | half-day deductions, and overtime qualification.
    |
    */
    'working_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
    'work_start_time' => env('HRM_WORK_START_TIME', '09:00:00'),
    'work_end_time' => env('HRM_WORK_END_TIME', '17:00:00'),
    'grace_period_minutes' => env('HRM_GRACE_PERIOD_MINUTES', 15), // Minutes after start time before marked late
    'half_day_threshold_hours' => env('HRM_HALF_DAY_THRESHOLD', 4), // Minimum hours required to count as half-day
    'full_day_threshold_hours' => env('HRM_FULL_DAY_THRESHOLD', 8), // Standard work hours per day
    'overtime_rate_multiplier' => env('HRM_OVERTIME_MULTIPLIER', 1.5),

    /*
    |--------------------------------------------------------------------------
    | Leave Settings
    |--------------------------------------------------------------------------
    */
    'default_leave_quotas' => [
        'Casual Leave' => 12,
        'Sick Leave' => 10,
        'Annual Leave' => 15,
        'Maternity Leave' => 90,
        'Paternity Leave' => 7,
        'Unpaid Leave' => 0, // 0 = unlimited unpaid
    ],

    /*
    |--------------------------------------------------------------------------
    | Payroll & Tax Settings
    |--------------------------------------------------------------------------
    */
    'default_salary_components' => [
        ['name' => 'Basic Salary', 'type' => 'earning', 'percentage' => 50, 'is_taxable' => true],
        ['name' => 'House Rent Allowance (HRA)', 'type' => 'earning', 'percentage' => 25, 'is_taxable' => true],
        ['name' => 'Transport Allowance', 'type' => 'earning', 'percentage' => 15, 'is_taxable' => false],
        ['name' => 'Special Allowance', 'type' => 'earning', 'percentage' => 10, 'is_taxable' => true],
        ['name' => 'Provident Fund (PF)', 'type' => 'deduction', 'percentage' => 10, 'is_taxable' => false], // 10% of basic
        ['name' => 'Professional Tax', 'type' => 'deduction', 'fixed_amount' => 20, 'is_taxable' => false],
    ],
];
