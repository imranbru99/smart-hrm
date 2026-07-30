<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Payslip extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_run_id',
        'employee_id',
        'payslip_number',
        'month',
        'year',
        'basic_salary',
        'total_allowances',
        'total_deductions',
        'loss_of_pay_deduction',
        'net_payable',
        'working_days',
        'present_days',
        'leave_days',
        'absent_days',
        'payment_method',
        'payment_status',
        'paid_at',
    ];

    protected $casts = [
        'year'                  => 'integer',
        'basic_salary'          => 'decimal:2',
        'total_allowances'      => 'decimal:2',
        'total_deductions'      => 'decimal:2',
        'loss_of_pay_deduction' => 'decimal:2',
        'net_payable'           => 'decimal:2',
        'present_days'          => 'decimal:2',
        'leave_days'            => 'decimal:2',
        'absent_days'           => 'decimal:2',
        'paid_at'               => 'datetime',
    ];

    public static function generateNumber($month, $year)
    {
        $prefix = "PS-{$year}{$month}-";
        $last = self::where('payslip_number', 'like', "{$prefix}%")
            ->orderBy('payslip_number', 'desc')
            ->first();

        $num = $last ? ((int) substr($last->payslip_number, -4)) + 1 : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Scope query for Manager departmental/team visibility or self.
     */
    public function scopeScoped($query)
    {
        $user = Auth::user();
        if (!$user) {
            return $query;
        }

        if ($user->hasRole(['Super Admin', 'HR Admin'])) {
            return $query;
        }

        if ($user->hasRole('Manager') && $user->employee) {
            $teamIds = Employee::where('reporting_manager_id', $user->employee->id)
                ->orWhere('id', $user->employee->id)
                ->orWhereIn('department_id', Department::where('head_employee_id', $user->employee->id)->pluck('id'))
                ->pluck('id');
            return $query->whereIn('employee_id', $teamIds);
        }

        if ($user->employee) {
            return $query->where('employee_id', $user->employee->id);
        }

        return $query->whereRaw('1 = 0');
    }

    public function payrollRun()
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
