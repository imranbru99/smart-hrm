<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollRun extends Model
{
    use HasFactory;

    protected $fillable = [
        'month',
        'year',
        'title',
        'status',
        'total_basic',
        'total_allowances',
        'total_deductions',
        'total_net',
        'processed_by',
        'paid_date',
        'notes',
    ];

    protected $casts = [
        'year'             => 'integer',
        'total_basic'      => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'total_net'        => 'decimal:2',
        'paid_date'        => 'date',
    ];

    public function recalculateTotals()
    {
        $this->total_basic = $this->payslips()->sum('basic_salary');
        $this->total_allowances = $this->payslips()->sum('total_allowances');
        $this->total_deductions = $this->payslips()->sum('total_deductions') + $this->payslips()->sum('loss_of_pay_deduction');
        $this->total_net = $this->payslips()->sum('net_payable');
        $this->save();
        return $this;
    }

    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
