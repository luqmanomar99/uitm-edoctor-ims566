<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table for all users (students, doctors, counselors, quit officers, admin)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('uitm_id', 20)->unique();
            $table->string('full_name', 120);
            $table->string('email', 120)->unique();
            $table->string('password', 255);
            $table->string('phone', 25)->nullable();
            $table->string('faculty', 120)->nullable();
            $table->enum('role', ['student', 'doctor', 'counselor', 'quit_consultant', 'admin'])->default('student');
            $table->string('specialty_title', 120)->nullable();
            $table->boolean('is_first_login')->default(false);
            $table->timestamp('activated_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Used for Forgot Password reset links
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 120)->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Stores active login sessions
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
