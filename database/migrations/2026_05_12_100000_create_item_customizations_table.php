<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_customizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();

            // Visual
            $table->string('base_color')->default('-');
            $table->string('uploaded_image')->nullable();          // path in storage

            // Image transform
            $table->string('offset_x')->default('-');              // e.g. "12" or "-"
            $table->string('offset_y')->default('-');
            $table->string('scale')->default('-');                 // e.g. "0.90" or "-"
            $table->string('rotation')->default('-');              // e.g. "45" (degrees) or "-"
            $table->boolean('repeat')->default(false);

            // Text
            $table->string('text_content')->default('-');
            $table->string('font_size')->default('-');             // e.g. "48" or "-"
            $table->string('text_color')->default('-');            // e.g. "#ffffff" or "-"

            // Effect
            $table->string('effect')->default('matte');            // matte | glossy
            $table->decimal('effect_price', 12, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_customizations');
    }
};
