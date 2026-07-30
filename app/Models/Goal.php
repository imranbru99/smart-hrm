<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Goal extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'appraisal_cycle_id',
        'title',
        'description',
        'category',
        'target_value',
        'current_value',
        'status',
        'weightage',
        'due_date',
    ];

    protected $casts = [
        'weightage' => 'integer',
        'due_date'  => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function appraisalCycle()
    {
        return $this->belongsTo(AppraisalCycle::class);
    }

    /**
     * Scope goals based on logged-in user role and department hierarchy.
     */
    public function scopeScoped(Builder $query, $user): Builder
    {
        if ($user->hasRole(['Super Admin', 'HR Admin'])) {
            return $query;
        }

        if ($user->hasRole('Manager')) {
            $managerEmployee = Employee::where('user_id', $user->id)->first();
            if ($managerEmployee && $managerEmployee->department_id) {
                return $query->whereHas('employee', function ($q) use ($managerEmployee) {
                    $q->where('department_id', $managerEmployee->department_id);
                });
            }
        }

        $employee = Employee::where('user_id', $user->id)->first();
        if ($employee) {
            return $query->where('employee_id', $employee->id);
        }

        return $query->whereRaw('1 = 0');
    }
}
