<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add biometric_device_id to employees table if not exists
        if (!Schema::hasColumn('employees', 'biometric_device_id')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->string('biometric_device_id', 50)->nullable()->index()->after('employee_code')->comment('User ID on hardware biometric/RFID scanner');
            });
        }

        // Biometric / Hardware Attendance Devices
        Schema::create('biometric_devices', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150); // e.g., "Main Gate Fingerprint", "Factory Floor Face Scanner"
            $table->string('ip_address', 50)->nullable();
            $table->integer('port')->default(4370); // Default ZKTeco port
            $table->string('serial_number', 100)->unique()->nullable();
            $table->string('device_model', 100)->nullable(); // e.g., "ZKTeco K40", "Hikvision DS-K1T", "eSSL F22"
            $table->string('location', 150)->nullable();
            $table->string('status', 30)->default('Active'); // Active, Offline, Maintenance
            $table->timestamp('last_sync_at')->nullable();
            $table->timestamps();
        });

        // Raw Device Punch Audit Logs
        Schema::create('attendance_device_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biometric_device_id')->nullable()->constrained('biometric_devices')->nullOnDelete();
            $table->string('device_user_id', 50)->index(); // Hardware user ID e.g. "101"
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->dateTime('punch_time')->index();
            $table->string('punch_type', 30)->default('Check-In'); // Check-In, Check-Out, Break-Out, Break-In, Auto
            $table->string('verification_mode', 30)->default('Fingerprint'); // Fingerprint, Face, RFID Card, Password, Web API, USB Upload
            $table->string('status', 30)->default('Pending'); // Processed, Pending, Failed, Ignored
            $table->text('failure_reason')->nullable();
            $table->timestamps();
        });

        // Ensure notifications table exists for database alerts
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_device_logs');
        Schema::dropIfExists('biometric_devices');
        if (Schema::hasColumn('employees', 'biometric_device_id')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('biometric_device_id');
            });
        }
    }
};
