<?php

namespace Database\Seeders;

use App\Models\Wheel;
use Illuminate\Database\Seeder;

class WheelSeeder extends Seeder
{
    public function run(): void
    {
        $wheels = [
            [
                'name' => 'Soft Wheels',
                'hardness_type' => 'soft',
                'durometer' => '78A – 87A',
                'price' => 200000,
                'stock' => 3,
                'grip_level' => 'High',
                'speed_level' => 'Moderate',
                'best_for' => 'Rough Roads',
                'feel' => 'Smooth & Grippy',
                'description' => 'Precision-poured from high-rebound urethane, tuned for responsive grip and controlled speed. Engineered to absorb impact while maintaining momentum across park transitions and raw street surfaces.',
                'image' => 'images/wheels.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Medium Wheels',
                'hardness_type' => 'medium',
                'durometer' => '88A – 95A',
                'price' => 250000,
                'stock' => 23,
                'grip_level' => 'Balanced',
                'speed_level' => 'Good',
                'best_for' => 'Park / Transition',
                'feel' => 'Versatile',
                'description' => 'Precision-poured from high-rebound urethane, tuned for responsive grip and controlled speed. Engineered to absorb impact while maintaining momentum across park transitions and raw street surfaces.',
                'image' => 'images/wheels.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Hard Wheels',
                'hardness_type' => 'hard',
                'durometer' => '96A – 101A',
                'price' => 300000,
                'stock' => 23,
                'grip_level' => 'Low',
                'speed_level' => 'Fast',
                'best_for' => 'Street / Skatepark',
                'feel' => 'Responsive & Slidey',
                'description' => 'Precision-poured from high-rebound urethane, tuned for responsive grip and controlled speed. Engineered to absorb impact while maintaining momentum across park transitions and raw street surfaces.',
                'image' => 'images/wheels.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($wheels as $wheel) {
            Wheel::create($wheel);
        }
    }
}
