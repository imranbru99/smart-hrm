<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiometricDevice extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'ip_address',
        'port',
        'serial_number',
        'device_model',
        'location',
        'status',
        'last_sync_at',
    ];

    protected $casts = [
        'last_sync_at' => 'datetime',
        'port'         => 'integer',
    ];

    public function logs()
    {
        return $this->hasMany(AttendanceDeviceLog::class, 'biometric_device_id');
    }
}
