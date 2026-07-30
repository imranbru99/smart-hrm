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
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->text('content');
            $table->string('type', 50)->default('General'); // General, Event, Policy, Holiday, Urgent
            $table->boolean('is_pinned')->default(false);
            $table->date('expires_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('company_assets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('asset_code', 50)->unique(); // e.g. LAP-2026-001
            $table->string('category', 50)->default('Laptop'); // Laptop, Monitor, Phone, Furniture, Vehicle, Other
            $table->string('serial_number', 100)->nullable();
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 10, 2)->nullable();
            $table->string('status', 30)->default('Available'); // Available, Allocated, In Repair, Retired
            $table->foreignId('assigned_to')->nullable()->constrained('employees')->nullOnDelete();
            $table->date('assigned_date')->nullable();
            $table->date('return_date')->nullable();
            $table->text('condition_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_assets');
        Schema::dropIfExists('announcements');
    }
};
