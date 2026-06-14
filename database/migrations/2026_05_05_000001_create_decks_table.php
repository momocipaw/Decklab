<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('size', 5, 2); // e.g., 7.80, 8.00, 8.25, 8.50
            $table->decimal('price', 12, 2);
            $table->integer('stock')->default(0);
            $table->decimal('length', 6, 3)->nullable();
            $table->decimal('width', 6, 3)->nullable();
            $table->decimal('wheelbase', 6, 3)->nullable();
            $table->decimal('nose', 6, 3)->nullable();
            $table->decimal('tail', 6, 3)->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decks');
    }
};
