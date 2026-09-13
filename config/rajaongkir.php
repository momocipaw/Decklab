<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Komerce Delivery API Configuration (via RajaOngkir Ecosystem)
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk integrasi dengan Delivery API dari Komerce/Komship.
    | Pastikan Anda mengisi API Key di file .env Anda.
    |
    | Lingkungan (Environment):
    |   - Sandbox    : https://api-sandbox.collaborator.komerce.id
    |   - Production : https://api-collaborator.komerce.id
    |
    */

    // Mengambil API Key dari .env, default null jika tidak diisi demi keamanan
    'api_key' => env('KOMERCE_DELIVERY_API_KEY', null),

    // Mengambil Base URL dari .env, jika tidak diset otomatis memakai mode Sandbox
    'base_url' => env('KOMERCE_API_BASE_URL', 'https://api.rajaongkir.com/starter'),

    'origin_city_id' => env('KOMERCE_ORIGIN_CITY_ID', 23),

    /*
    |--------------------------------------------------------------------------
    | Kurir yang Tersedia
    |--------------------------------------------------------------------------
    | Daftar kurir yang didukung oleh Delivery API Komerce.
    |
    */
    'couriers' => [
        'jne' => 'JNE',
        'jnt' => 'J&T Express',
        'sicepat' => 'SiCepat',
        'pos' => 'POS Indonesia',
        'anteraja' => 'Anteraja',
        'tiki' => 'TIKI',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Weight (gram)
    |--------------------------------------------------------------------------
    */
    'default_weight_per_item' => 500, // gram (per item skateboard component)

];