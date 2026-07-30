<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PerformanceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'appraisal_cycle_id',
        'employee_id',
        'reviewer_id',
        'self_rating',
        'self_comment',
        'reviewer_rating',
        'reviewer_comment',
        'final_score',
        'status',
    ];

    protected $casts = [
        'self_rating'     => 'integer',
        'reviewer_rating' => 'integer',
        'final_score'     => 'decimal:2',
    ];

    public function appraisalCycle()
    {
        return $this->belongsTo(AppraisalCycle::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /**
     * Scope reviews based on logged-in user role and department hierarchy.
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
