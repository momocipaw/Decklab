<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('decks', function (Blueprint $table) {
            $table->string('sku')->nullable()->unique()->after('name');
        });

        Schema::table('trucks', function (Blueprint $table) {
            $table->string('sku')->nullable()->unique()->after('name');
        });

        Schema::table('wheels', function (Blueprint $table) {
            $table->string('sku')->nullable()->unique()->after('name');
        });

        Schema::table('griptapes', function (Blueprint $table) {
            $table->string('sku')->nullable()->unique()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('decks', function (Blueprint $table) {
            $table->dropColumn('sku');
        });
        Schema::table('trucks', function (Blueprint $table) {
            $table->dropColumn('sku');
        });
        Schema::table('wheels', function (Blueprint $table) {
            $table->dropColumn('sku');
        });
        Schema::table('griptapes', function (Blueprint $table) {
            $table->dropColumn('sku');
        });
    }
};
