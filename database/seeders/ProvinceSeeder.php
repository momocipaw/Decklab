<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = [
            ['rajaongkir_id' => 1,  'name' => 'Bali'],
            ['rajaongkir_id' => 2,  'name' => 'Bangka Belitung'],
            ['rajaongkir_id' => 3,  'name' => 'Banten'],
            ['rajaongkir_id' => 4,  'name' => 'Bengkulu'],
            ['rajaongkir_id' => 5,  'name' => 'DI Yogyakarta'],
            ['rajaongkir_id' => 6,  'name' => 'DKI Jakarta'],
            ['rajaongkir_id' => 7,  'name' => 'Gorontalo'],
            ['rajaongkir_id' => 8,  'name' => 'Jambi'],
            ['rajaongkir_id' => 9,  'name' => 'Jawa Barat'],
            ['rajaongkir_id' => 10, 'name' => 'Jawa Tengah'],
            ['rajaongkir_id' => 11, 'name' => 'Jawa Timur'],
            ['rajaongkir_id' => 12, 'name' => 'Kalimantan Barat'],
            ['rajaongkir_id' => 13, 'name' => 'Kalimantan Selatan'],
            ['rajaongkir_id' => 14, 'name' => 'Kalimantan Tengah'],
            ['rajaongkir_id' => 15, 'name' => 'Kalimantan Timur'],
            ['rajaongkir_id' => 16, 'name' => 'Kalimantan Utara'],
            ['rajaongkir_id' => 17, 'name' => 'Kepulauan Riau'],
            ['rajaongkir_id' => 18, 'name' => 'Lampung'],
            ['rajaongkir_id' => 19, 'name' => 'Maluku'],
            ['rajaongkir_id' => 20, 'name' => 'Maluku Utara'],
            ['rajaongkir_id' => 21, 'name' => 'Nanggroe Aceh Darussalam'],
            ['rajaongkir_id' => 22, 'name' => 'Nusa Tenggara Barat (NTB)'],
            ['rajaongkir_id' => 23, 'name' => 'Nusa Tenggara Timur (NTT)'],
            ['rajaongkir_id' => 24, 'name' => 'Papua'],
            ['rajaongkir_id' => 25, 'name' => 'Papua Barat'],
            ['rajaongkir_id' => 26, 'name' => 'Riau'],
            ['rajaongkir_id' => 27, 'name' => 'Sulawesi Barat'],
            ['rajaongkir_id' => 28, 'name' => 'Sulawesi Selatan'],
            ['rajaongkir_id' => 29, 'name' => 'Sulawesi Tengah'],
            ['rajaongkir_id' => 30, 'name' => 'Sulawesi Tenggara'],
            ['rajaongkir_id' => 31, 'name' => 'Sulawesi Utara'],
            ['rajaongkir_id' => 32, 'name' => 'Sumatera Barat'],
            ['rajaongkir_id' => 33, 'name' => 'Sumatera Selatan'],
            ['rajaongkir_id' => 34, 'name' => 'Sumatera Utara'],
        ];

        $now = now();
        foreach ($provinces as &$p) {
            $p['created_at'] = $now;
            $p['updated_at'] = $now;
        }

        DB::table('provinces')->insertOrIgnore($provinces);
    }
}
