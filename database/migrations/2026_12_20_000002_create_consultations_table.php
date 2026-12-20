<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Unified Consultations table for Doctor, Stress Consultant, and Quit Smoking & Vape services.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no', 25)->unique();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('service_type', ['doctor', 'stress', 'quit_smoking'])->default('doctor');
            $table->string('concern_code', 30);
            $table->string('concern_label', 140);
            $table->unsignedInteger('duration_days')->default(1);
            $table->unsignedTinyInteger('severity_level')->nullable()->comment('1-10 Stress level or Quit Readiness');
            $table->string('habit_details', 180)->nullable()->comment('For quit_smoking: product & daily use');
            $table->date('target_quit_date')->nullable();
            $table->string('prior_medication', 255)->default('None');
            $table->text('symptoms_detail');
            $table->enum('consult_mode', ['chat', 'video'])->default('chat');
            $table->string('meeting_link', 255)->nullable();
            $table->enum('status', ['Waiting', 'Accepted', 'In Progress', 'Completed', 'Cancelled'])->default('Waiting');
            $table->text('doctor_notes')->nullable();
            $table->enum('mc_eligible', ['Pending', 'Yes', 'No'])->default('Pending');
            $table->unsignedInteger('mc_days')->default(0);
            $table->enum('pickup_status', ['Not Applicable', 'Ready for Pickup', 'Picked Up'])->default('Not Applicable');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
