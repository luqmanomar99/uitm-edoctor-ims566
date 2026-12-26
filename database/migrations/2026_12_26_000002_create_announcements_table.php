<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Stores Health Infographics and Clinic Memos
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->foreignId('category_id')->nullable()->constrained('content_categories')->nullOnDelete();
            $table->enum('content_type', ['infographic', 'memo'])->default('infographic');
            $table->string('excerpt', 280);
            $table->string('infographic_stat', 100)->nullable();
            $table->string('read_time', 25)->default('3 min read');
            $table->enum('related_service', ['none', 'doctor', 'stress', 'quit_smoking'])->default('none');
            $table->longText('content');
            $table->text('tips')->nullable();
            $table->string('image_key', 60)->nullable();
            $table->string('image_path', 255)->nullable();
            $table->boolean('show_in_slider')->default(false);
            $table->boolean('is_urgent')->default(false);
            $table->date('published_date');
            $table->date('effective_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
