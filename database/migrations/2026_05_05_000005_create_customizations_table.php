<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('product_type'); // deck, wheel, griptape
            $table->unsignedBigInteger('product_id');
            $table->string('color')->nullable(); // hex color
            $table->string('uploaded_image')->nullable(); // path to uploaded image
            $table->json('image_settings')->nullable(); // offsetX, offsetY, scale, rotation, repeat
            $table->string('text_content')->nullable();
            $table->integer('font_size')->nullable();
            $table->string('text_color')->nullable(); // hex color
            $table->enum('effect', ['matte', 'glossy'])->default('matte');
            $table->decimal('effect_price', 12, 2)->default(0);
            $table->string('preview_image')->nullable(); // rendered snapshot
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customizations');
    }
};
