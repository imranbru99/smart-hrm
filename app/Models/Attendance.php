<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'date',
        'check_in',
        'check_out',
        'status',
        'work_hours',
        'late_minutes',
        'overtime_minutes',
        'ip_address',
        'notes',
        'is_regularized',
    ];

    protected $casts = [
        'date' => 'date',
        'is_regularized' => 'boolean',
        'work_hours' => 'decimal:2',
    ];

    /**
     * Calculate work hours and overtime based on check in / out.
     */
    public function calculateWorkHours($standardDailyHours = 8.0)
    {
        if ($this->check_in && $this->check_out) {
            $in = Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->check_in);
            $out = Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->check_out);
            
            if ($out->greaterThan($in)) {
                $diffMinutes = $in->diffInMinutes($out);
                $this->work_hours = round($diffMinutes / 60, 2);

                if ($this->work_hours > $standardDailyHours) {
                    $this->overtime_minutes = (int) round(($this->work_hours - $standardDailyHours) * 60);
                } else {
                    $this->overtime_minutes = 0;
                }

                if ($this->work_hours < 4.0) {
                    $this->status = 'Half Day';
                } elseif ($this->status === 'Absent' || $this->status === 'Half Day') {
                    $this->status = 'Present';
                }
            }
        }
        return $this;
    }

    /**
     * Check for late arrival against start time.
     */
    public function checkLateArrival($startTime = null, $graceMinutes = 15)
    {
        if (!$startTime) {
            $startTime = config('hrm.working_hours.start', '09:00:00');
        }

        if ($this->check_in) {
            $expected = Carbon::parse($this->date->format('Y-m-d') . ' ' . $startTime)->addMinutes($graceMinutes);
            $actual = Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->check_in);

            if ($actual->greaterThan($expected)) {
                $this->late_minutes = $expected->diffInMinutes($actual);
                if ($this->status !== 'Half Day' && $this->status !== 'Leave' && $this->status !== 'On Duty') {
                    $this->status = 'Late';
                }
            } else {
                $this->late_minutes = 0;
            }
        }
        return $this;
    }

    /**
     * Scope query for Manager departmental/team visibility.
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

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function regularizations()
    {
        return $this->hasMany(AttendanceRegularization::class);
    }
}
