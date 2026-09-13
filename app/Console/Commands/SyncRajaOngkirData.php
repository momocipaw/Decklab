<?php

namespace App\Console\Commands;

use App\Services\RajaOngkirService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SyncRajaOngkirData extends Command
{
    protected $signature = 'rajaongkir:sync';
    protected $description = 'Sinkronisasi data provinsi & kota dari RajaOngkir ke file JSON lokal';

    public function handle(): int
    {
        $dir = storage_path('app/rajaongkir');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $svc = new RajaOngkirService();

        // --- Provinces ---
        $this->info('Mengambil data provinsi...');
        $provinces = $svc->fetchProvincesFromApi();

        if (!empty($provinces)) {
            File::put("$dir/provinces.json", json_encode($provinces, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $this->info('[OK] ' . count($provinces) . ' provinsi disimpan.');
        } else {
            $this->error('Gagal mengambil data provinsi dari API.');
            return self::FAILURE;
        }

        // --- Cities ---
        $this->info('Mengambil data kota...');
        $cities = $svc->fetchCitiesFromApi();

        if (!empty($cities)) {
            File::put("$dir/cities.json", json_encode($cities, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $this->info('[OK] ' . count($cities) . ' kota disimpan.');
        } else {
            $this->error('Gagal mengambil data kota dari API.');
            return self::FAILURE;
        }

        $this->newLine();
        $this->info('✅ Sinkronisasi selesai! Data disimpan di storage/app/rajaongkir/');

        return self::SUCCESS;
    }
}
