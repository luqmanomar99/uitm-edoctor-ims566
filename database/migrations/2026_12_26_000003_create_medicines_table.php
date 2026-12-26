<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Master medicine list used by doctors when creating prescriptions
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('medicine_code', 20)->unique();
            $table->string('medicine_name', 140);
            $table->string('category', 60);
            $table->string('dosage_form', 40);
            $table->string('default_dosage', 100);
            $table->string('default_frequency', 100);
            $table->string('default_duration', 60);
            $table->string('indication', 200);
            $table->unsignedInteger('stock_qty')->default(50);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
