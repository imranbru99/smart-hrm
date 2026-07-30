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
        Schema::create('salary_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->unique()->constrained('employees')->cascadeOnDelete();
            $table->decimal('basic_salary', 10, 2)->default(0.00);
            $table->decimal('house_rent_allowance', 10, 2)->default(0.00);
            $table->decimal('medical_allowance', 10, 2)->default(0.00);
            $table->decimal('transport_allowance', 10, 2)->default(0.00);
            $table->decimal('other_allowance', 10, 2)->default(0.00);
            $table->decimal('tax_deduction', 10, 2)->default(0.00);
            $table->decimal('provident_fund', 10, 2)->default(0.00);
            $table->decimal('other_deduction', 10, 2)->default(0.00);
            $table->decimal('net_salary', 10, 2)->default(0.00);
            $table->date('effective_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('payroll_runs', function (Blueprint $table) {
            $table->id();
            $table->string('month', 2); // '01'..'12'
            $table->integer('year');
            $table->string('title', 100);
            $table->string('status', 20)->default('Draft'); // Draft, Processed, Paid
            $table->decimal('total_basic', 12, 2)->default(0.00);
            $table->decimal('total_allowances', 12, 2)->default(0.00);
            $table->decimal('total_deductions', 12, 2)->default(0.00);
            $table->decimal('total_net', 12, 2)->default(0.00);
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('paid_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['month', 'year']);
        });

        Schema::create('payslips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_run_id')->constrained('payroll_runs')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('payslip_number', 50)->unique();
            $table->string('month', 2);
            $table->integer('year');
            $table->decimal('basic_salary', 10, 2)->default(0.00);
            $table->decimal('total_allowances', 10, 2)->default(0.00);
            $table->decimal('total_deductions', 10, 2)->default(0.00);
            $table->decimal('loss_of_pay_deduction', 10, 2)->default(0.00);
            $table->decimal('net_payable', 10, 2)->default(0.00);
            $table->integer('working_days')->default(30);
            $table->decimal('present_days', 5, 2)->default(30.00);
            $table->decimal('leave_days', 5, 2)->default(0.00);
            $table->decimal('absent_days', 5, 2)->default(0.00);
            $table->string('payment_method', 50)->default('Bank Transfer');
            $table->string('payment_status', 20)->default('Pending'); // Pending, Paid
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['payroll_run_id', 'employee_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payslips');
        Schema::dropIfExists('payroll_runs');
        Schema::dropIfExists('salary_structures');
    }
};
