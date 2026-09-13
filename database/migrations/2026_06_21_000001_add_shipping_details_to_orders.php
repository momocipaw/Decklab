<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // ID kota tujuan dari RajaOngkir
            $table->unsignedInteger('destination_city_id')->nullable()->after('shipping_zone');

            // Kurir yang dipilih (jne, jnt, sicepat, dll)
            $table->string('courier')->nullable()->after('destination_city_id');

            // Layanan kurir (REG, YES, OKE, dll)
            $table->string('shipping_service')->nullable()->after('courier');

            // Estimasi hari
            $table->string('shipping_etd')->nullable()->after('shipping_service');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['destination_city_id', 'courier', 'shipping_service', 'shipping_etd']);
        });
    }
};
