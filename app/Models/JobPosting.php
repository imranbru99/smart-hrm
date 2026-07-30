<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPosting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'department_id',
        'designation_id',
        'location',
        'employment_type',
        'vacancies',
        'salary_range',
        'description',
        'requirements',
        'status',
        'posted_by',
        'closing_date',
    ];

    protected $casts = [
        'vacancies'    => 'integer',
        'closing_date' => 'date',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function poster()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
