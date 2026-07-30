<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AttendanceRegularization extends Model
{
    use HasFactory;

    protected $fillable = [
        'attendance_id',
        'employee_id',
        'date',
        'requested_check_in',
        'requested_check_out',
        'reason',
        'status',
        'reviewed_by',
        'review_notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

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

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
