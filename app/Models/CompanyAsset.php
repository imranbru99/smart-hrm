<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class CompanyAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'asset_code',
        'category',
        'serial_number',
        'purchase_date',
        'purchase_price',
        'status',
        'assigned_to',
        'assigned_date',
        'return_date',
        'condition_notes',
    ];

    protected $casts = [
        'purchase_date'  => 'date',
        'assigned_date'  => 'date',
        'return_date'    => 'date',
        'purchase_price' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'assigned_to');
    }

    /**
     * Scope assets based on user role and department hierarchy.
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
            return $query->where('assigned_to', $employee->id);
        }

        return $query->whereRaw('1 = 0');
    }
}
