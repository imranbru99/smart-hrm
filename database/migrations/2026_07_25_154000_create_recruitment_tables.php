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
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('designation_id')->nullable()->constrained('designations')->nullOnDelete();
            $table->string('location', 100)->default('On-site / Headquarters');
            $table->string('employment_type', 50)->default('Full-time'); // Full-time, Part-time, Contract, Internship
            $table->integer('vacancies')->default(1);
            $table->string('salary_range', 100)->nullable();
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->string('status', 20)->default('Open'); // Open, Closed, Draft
            $table->foreignId('posted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('closing_date')->nullable();
            $table->timestamps();
        });

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')->constrained('job_postings')->cascadeOnDelete();
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('email', 100);
            $table->string('phone', 30)->nullable();
            $table->string('resume_path')->nullable();
            $table->text('cover_letter')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->string('status', 30)->default('Applied'); // Applied, Screening, Interview, Offered, Rejected, Hired
            $table->unsignedTinyInteger('rating')->nullable(); // 1 to 5
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_application_id')->constrained('job_applications')->cascadeOnDelete();
            $table->foreignId('interviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('scheduled_at');
            $table->string('location_or_link', 255)->default('Online Meeting');
            $table->string('status', 30)->default('Scheduled'); // Scheduled, Completed, Cancelled
            $table->text('feedback')->nullable();
            $table->unsignedTinyInteger('rating')->nullable(); // 1 to 5
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('job_postings');
    }
};
