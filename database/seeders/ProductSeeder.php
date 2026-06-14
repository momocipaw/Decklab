<?php

namespace Database\Seeders;

use App\Models\Deck;
use App\Models\Wheel;
use App\Models\Truck;
use App\Models\Griptape;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Decks - 4 sizes
        $decks = [
            [
                'name' => 'DeckLab Classic 7.75"',
                'size' => 7.75,
                'price' => 350000,
                'stock' => 25,
                'length' => 31.125,
                'width' => 7.750,
                'wheelbase' => 14.000,
                'nose' => 6.875,
                'tail' => 6.500,
                'description' => 'Perfect for technical street skating. Narrow width gives you faster flips and better control on ledges and rails.',
                'is_active' => true,
            ],
            [
                'name' => 'DeckLab Standard 8.0"',
                'size' => 8.00,
                'price' => 375000,
                'stock' => 30,
                'length' => 31.625,
                'width' => 8.000,
                'wheelbase' => 14.250,
                'nose' => 6.938,
                'tail' => 6.563,
                'description' => 'The most versatile size. Great for all-around skating - street, park, and transition.',
                'is_active' => true,
            ],
            [
                'name' => 'DeckLab Pro 8.25"',
                'size' => 8.25,
                'price' => 400000,
                'stock' => 20,
                'length' => 32.000,
                'width' => 8.250,
                'wheelbase' => 14.380,
                'nose' => 7.000,
                'tail' => 6.625,
                'description' => 'Extra width for stability on transition and vert. More surface area for confident landings.',
                'is_active' => true,
            ],
            [
                'name' => 'DeckLab Wide 8.5"',
                'size' => 8.50,
                'price' => 425000,
                'stock' => 15,
                'length' => 32.250,
                'width' => 8.500,
                'wheelbase' => 14.500,
                'nose' => 7.063,
                'tail' => 6.688,
                'description' => 'Maximum stability for pool, bowl, and vert riding. Wide platform for powerful carves.',
                'is_active' => true,
            ],
        ];

        foreach ($decks as $deck) {
            Deck::create($deck);
        }

        // Wheels - 3 types
        $wheels = [
            [
                'name' => 'DeckLab Soft Wheels 78A',
                'hardness_type' => 'soft',
                'durometer' => '78A',
                'price' => 250000,
                'stock' => 40,
                'grip_level' => 'High',
                'speed_level' => 'Medium',
                'best_for' => 'Cruising, Filmers',
                'feel' => 'Smooth & Comfortable',
                'description' => 'Soft wheels perfect for cruising and rough terrain. Maximum grip and smooth ride quality.',
                'is_active' => true,
            ],
            [
                'name' => 'DeckLab Medium Wheels 95A',
                'hardness_type' => 'medium',
                'durometer' => '95A',
                'price' => 275000,
                'stock' => 35,
                'grip_level' => 'Medium',
                'speed_level' => 'Medium-High',
                'best_for' => 'All-around, Street & Park',
                'feel' => 'Balanced & Responsive',
                'description' => 'Versatile wheels that handle both street and park terrain. Good balance of grip and slide.',
                'is_active' => true,
            ],
            [
                'name' => 'DeckLab Hard Wheels 101A',
                'hardness_type' => 'hard',
                'durometer' => '101A',
                'price' => 300000,
                'stock' => 30,
                'grip_level' => 'Low',
                'speed_level' => 'High',
                'best_for' => 'Street, Tricks',
                'feel' => 'Fast & Slidey',
                'description' => 'Competition-grade hard wheels for maximum speed and slidability on smooth surfaces.',
                'is_active' => true,
            ],
        ];

        foreach ($wheels as $wheel) {
            Wheel::create($wheel);
        }

        // Trucks - 3 types
        $trucks = [
            [
                'name' => 'DeckLab Standard Truck - Forged steel construction for everyday riding',
                'type' => 'standard',
                'price' => 450000,
                'stock' => 20,
                'description' => 'The Standard Skateboard Truck is built for reliable all-around performance, featuring a solid construction that delivers consistent stability, smooth turning response, and dependable durability for everyday street and park riding.',
                'is_active' => true,
            ],
            [
                'name' => 'DeckLab Hollow Truck - Hollowed-out kingpin and axle for lighter weight',
                'type' => 'hollow',
                'price' => 550000,
                'stock' => 15,
                'description' => 'The Hollow Skateboard Truck features a hollowed-out kingpin and axle, significantly reducing weight without sacrificing strength. Perfect for skaters who want quicker flip tricks and a more responsive feel.',
                'is_active' => true,
            ],
            [
                'name' => 'DeckLab Titanium Truck - Premium titanium alloy for maximum performance',
                'type' => 'titanium',
                'price' => 750000,
                'stock' => 10,
                'description' => 'The Titanium Skateboard Truck represents the pinnacle of truck engineering. Ultra-lightweight titanium alloy construction provides the ultimate combination of strength, responsiveness, and featherweight performance.',
                'is_active' => true,
            ],
        ];

        foreach ($trucks as $truck) {
            Truck::create($truck);
        }

        // Griptape - 1 type
        Griptape::create([
            'name' => 'DeckLab Premium Griptape',
            'price' => 150000,
            'stock' => 50,
            'description' => 'Premium silicon carbide griptape with superior adhesive backing. Delivers maximum traction and consistent performance. Features bubble-free application and long-lasting durability for all skating styles.',
            'is_active' => true,
        ]);
    }
}
