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
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('country', 100)->default('USA');
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('head_employee_id')->nullable(); // Foreign key added later to avoid circular dependency
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('designations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('level', 50)->nullable(); // Junior, Mid-Level, Senior, Lead, Executive
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code', 20)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            
            // Personal Info
            $table->string('first_name');
            $table->string('last_name');
            $table->string('gender', 20)->nullable(); // Male, Female, Other
            $table->date('date_of_birth')->nullable();
            $table->string('marital_status', 20)->nullable(); // Single, Married, Divorced

            // Organizational Linkage
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('designation_id')->nullable()->constrained('designations')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->unsignedBigInteger('reporting_manager_id')->nullable();
            $table->foreign('reporting_manager_id')->references('id')->on('employees')->nullOnDelete();

            // Employment Dates & Status
            $table->date('date_of_joining')->nullable();
            $table->date('date_of_confirmation')->nullable();
            $table->date('date_of_exit')->nullable();
            $table->string('employment_status', 30)->default('Probation'); // Probation, Confirmed, Resigned, Terminated

            // Contact Details
            $table->string('personal_email')->nullable();
            $table->string('work_phone', 30)->nullable();
            $table->string('personal_phone', 30)->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone', 30)->nullable();
            $table->string('emergency_contact_relation', 50)->nullable();
            $table->text('current_address')->nullable();
            $table->text('permanent_address')->nullable();

            // Bank & Tax Details
            $table->string('bank_name')->nullable();
            $table->string('bank_account_title')->nullable();
            $table->string('bank_account_number', 50)->nullable();
            $table->string('bank_iban_ifsc', 50)->nullable();
            $table->string('tax_id_number', 50)->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // Now add the circular foreign key for department head
        Schema::table('departments', function (Blueprint $table) {
            $table->foreign('head_employee_id')->references('id')->on('employees')->nullOnDelete();
        });

        Schema::create('employee_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('title'); // Contract, ID Card, Degree, Certificate, etc.
            $table->string('file_path');
            $table->string('file_type', 50)->nullable(); // pdf, jpg, png
            $table->date('expiry_date')->nullable();
            $table->boolean('is_verified')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['head_employee_id']);
        });

        Schema::dropIfExists('employee_documents');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('designations');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('branches');
    }
};
