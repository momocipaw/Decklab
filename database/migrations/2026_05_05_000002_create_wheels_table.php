<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wheels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('hardness_type', ['soft', 'medium', 'hard']);
            $table->string('durometer'); // e.g., "78A – 87A"
            $table->decimal('price', 12, 2);
            $table->integer('stock')->default(0);
            $table->string('grip_level')->nullable(); // High, Balanced, Low
            $table->string('speed_level')->nullable(); // Moderate, Good, Fast
            $table->string('best_for')->nullable(); // Rough Roads, Park, Street
            $table->string('feel')->nullable(); // Smooth & Grippy, Versatile, etc.
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wheels');
    }
};
