<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            DeckSeeder::class,
            WheelSeeder::class,
            TruckSeeder::class,
            GriptapeSeeder::class,
            ProvinceSeeder::class,
            CitySeeder::class,
            CustomerDummySeeder::class,
        ]);
    }
}
