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
        Schema::create('appraisal_cycles', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 30)->default('Active'); // Active, Closed, Draft
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('appraisal_cycle_id')->nullable()->constrained('appraisal_cycles')->nullOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('category', 50)->default('KPI'); // KPI, OKRs, Personal Development, Project Target
            $table->string('target_value', 100)->nullable();
            $table->string('current_value', 100)->nullable();
            $table->string('status', 30)->default('In Progress'); // Not Started, In Progress, Completed, Exceeded, Missed
            $table->unsignedTinyInteger('weightage')->default(20); // Percentage weightage in overall evaluation
            $table->date('due_date')->nullable();
            $table->timestamps();
        });

        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appraisal_cycle_id')->constrained('appraisal_cycles')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('self_rating')->nullable(); // 1 to 5
            $table->text('self_comment')->nullable();
            $table->unsignedTinyInteger('reviewer_rating')->nullable(); // 1 to 5
            $table->text('reviewer_comment')->nullable();
            $table->decimal('final_score', 3, 2)->nullable(); // e.g. 4.50
            $table->string('status', 50)->default('Self Review Pending'); // Self Review Pending, Manager Review Pending, Completed, Acknowledged
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_reviews');
        Schema::dropIfExists('goals');
        Schema::dropIfExists('appraisal_cycles');
    }
};
