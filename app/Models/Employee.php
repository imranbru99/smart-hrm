<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_code',
        'biometric_device_id',
        'user_id',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'marital_status',
        'department_id',
        'designation_id',
        'branch_id',
        'reporting_manager_id',
        'date_of_joining',
        'date_of_confirmation',
        'date_of_exit',
        'employment_status',
        'personal_email',
        'work_phone',
        'personal_phone',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relation',
        'current_address',
        'permanent_address',
        'bank_name',
        'bank_account_title',
        'bank_account_number',
        'bank_iban_ifsc',
        'tax_id_number',
        'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_joining' => 'date',
        'date_of_confirmation' => 'date',
        'date_of_exit' => 'date',
        'is_active' => 'boolean',
    ];

    protected $appends = ['full_name'];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public static function generateCode(): string
    {
        $lastEmployee = self::withTrashed()->orderBy('id', 'desc')->first();
        $nextId = $lastEmployee ? ($lastEmployee->id + 1) : 1;
        return 'EMP-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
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

        // Super Admin and HR Admin can view all employees
        if ($user->hasRole(['Super Admin', 'HR Admin'])) {
            return $query;
        }

        // Managers only see themselves and their direct team reports or department members if department head
        if ($user->hasRole('Manager') && $user->employee) {
            return $query->where(function ($q) use ($user) {
                $q->where('reporting_manager_id', $user->employee->id)
                  ->orWhere('id', $user->employee->id)
                  ->orWhereIn('department_id', Department::where('head_employee_id', $user->employee->id)->pluck('id'));
            });
        }

        // Regular employee sees only their own profile
        if ($user->employee) {
            return $query->where('id', $user->employee->id);
        }

        return $query->whereRaw('1 = 0'); // No access if no profile linked
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'reporting_manager_id');
    }

    public function directReports()
    {
        return $this->hasMany(Employee::class, 'reporting_manager_id');
    }

    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class);
    }
}
