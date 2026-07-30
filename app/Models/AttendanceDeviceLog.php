<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AttendanceDeviceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'biometric_device_id',
        'device_user_id',
        'employee_id',
        'punch_time',
        'punch_type',
        'verification_mode',
        'status',
        'failure_reason',
    ];

    protected $casts = [
        'punch_time' => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(BiometricDevice::class, 'biometric_device_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
