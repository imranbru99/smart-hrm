<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryStructure extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'basic_salary',
        'house_rent_allowance',
        'medical_allowance',
        'transport_allowance',
        'other_allowance',
        'tax_deduction',
        'provident_fund',
        'other_deduction',
        'net_salary',
        'effective_date',
        'is_active',
    ];

    protected $casts = [
        'basic_salary'         => 'decimal:2',
        'house_rent_allowance' => 'decimal:2',
        'medical_allowance'    => 'decimal:2',
        'transport_allowance'  => 'decimal:2',
        'other_allowance'      => 'decimal:2',
        'tax_deduction'        => 'decimal:2',
        'provident_fund'       => 'decimal:2',
        'other_deduction'      => 'decimal:2',
        'net_salary'           => 'decimal:2',
        'effective_date'       => 'date',
        'is_active'            => 'boolean',
    ];

    public function calculateNetSalary()
    {
        $allowances = $this->house_rent_allowance + $this->medical_allowance + $this->transport_allowance + $this->other_allowance;
        $deductions = $this->tax_deduction + $this->provident_fund + $this->other_deduction;
        $this->net_salary = round($this->basic_salary + $allowances - $deductions, 2);
        return $this;
    }

    public function getTotalAllowancesAttribute()
    {
        return round($this->house_rent_allowance + $this->medical_allowance + $this->transport_allowance + $this->other_allowance, 2);
    }

    public function getTotalDeductionsAttribute()
    {
        return round($this->tax_deduction + $this->provident_fund + $this->other_deduction, 2);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
