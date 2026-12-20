<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Users table for Pusat Kesihatan UiTM e-Doctor Portal (Students + 3 Specialist Roles),
 * plus Laravel's default password_reset_tokens and sessions tables.
 * Replaces Laravel's default 0001_01_01_000000_create_users_table.php cleanly.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('uitm_id', 20)->unique();
            $table->string('full_name', 120);
            $table->string('email', 120)->unique();
            $table->string('password');
            $table->string('phone', 25)->nullable();
            $table->string('faculty', 120)->nullable();
            $table->enum('role', ['student', 'doctor', 'counselor', 'quit_consultant'])->default('student');
            $table->string('specialty_title', 120)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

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
