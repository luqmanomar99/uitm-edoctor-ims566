<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Health Announcements & Student Wellness Articles (including homepage slider flag).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('category', 60);
            $table->string('excerpt', 280);
            $table->string('infographic_stat', 100)->nullable();
            $table->string('read_time', 25)->default('4 min read');
            $table->enum('related_service', ['none', 'doctor', 'stress', 'quit_smoking'])->default('none');
            $table->longText('content');
            $table->text('tips')->nullable();
            $table->string('image_key', 60);
            $table->boolean('show_in_slider')->default(true);
            $table->date('published_date');
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
