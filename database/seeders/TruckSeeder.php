<?php

namespace Database\Seeders;

use App\Models\Truck;
use Illuminate\Database\Seeder;

class TruckSeeder extends Seeder
{
    public function run(): void
    {
        $trucks = [
            [
                'name' => 'Standard',
                'type' => 'standard',
                'price' => 500000,
                'stock' => 8,
                'description' => 'Polished Standard Skateboard Truck',
                'image' => 'images/standard/standard3.jpeg',
                'brand_image' => 'images/Independent-trucks.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Hollow',
                'type' => 'hollow',
                'price' => 600000,
                'stock' => 11,
                'description' => 'Forged Hollow Skateboard Truck',
                'image' => 'images/Independent-trucks.jpg',
                'brand_image' => 'images/Independent-trucks.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Titanium',
                'type' => 'titanium',
                'price' => 700000,
                'stock' => 3,
                'description' => 'Forged Titanium Skateboard Truck',
                'image' => 'images/titanium/titanium3.jpeg',
                'brand_image' => 'images/Independent-trucks.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($trucks as $truck) {
            Truck::create($truck);
        }
    }
}
