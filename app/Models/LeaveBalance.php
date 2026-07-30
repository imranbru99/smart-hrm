<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'year',
        'total_days',
        'used_days',
        'pending_days',
    ];

    protected $casts = [
        'year'         => 'integer',
        'total_days'   => 'decimal:2',
        'used_days'    => 'decimal:2',
        'pending_days' => 'decimal:2',
    ];

    protected $appends = ['remaining_days'];

    public function getRemainingDaysAttribute()
    {
        return max(0, round($this->total_days - $this->used_days - $this->pending_days, 2));
    }

    /**
     * Initialize balances for an employee for a given year based on active LeaveTypes.
     */
    public static function initializeForEmployee(Employee $employee, $year = null)
    {
        $year = $year ?: date('Y');
        $types = LeaveType::where('is_active', true)->get();

        foreach ($types as $type) {
            self::firstOrCreate(
                [
                    'employee_id'   => $employee->id,
                    'leave_type_id' => $type->id,
                    'year'          => $year,
                ],
                [
                    'total_days'    => $type->days_per_year,
                    'used_days'     => 0.00,
                    'pending_days'  => 0.00,
                ]
            );
        }
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }
}
