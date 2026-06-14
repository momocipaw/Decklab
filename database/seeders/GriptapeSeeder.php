<?php

namespace Database\Seeders;

use App\Models\Griptape;
use Illuminate\Database\Seeder;

class GriptapeSeeder extends Seeder
{
    public function run(): void
    {
        Griptape::create([
            'name' => 'DeckLab Griptape',
            'price' => 150000,
            'stock' => 15,
            'description' => 'The griptape is precision-crafted from premium materials with superior adhesive backing to deliver maximum traction and consistent performance under pressure. Features bubble-free application and long-lasting durability for all skating styles.',
            'image' => 'images/griptape.jpg',
            'is_active' => true,
        ]);
    }
}
