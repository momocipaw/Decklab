<?php

namespace Database\Seeders;

use App\Models\Deck;
use Illuminate\Database\Seeder;

class DeckSeeder extends Seeder
{
    public function run(): void
    {
        $decks = [
            [
                'name' => 'Deck 7.8"',
                'size' => 7.80,
                'price' => 550000,
                'stock' => 12,
                'length' => 32.000,
                'width' => 7.787,
                'wheelbase' => 14.000,
                'nose' => 7.125,
                'tail' => 6.750,
                'description' => 'The deck is precision-crafted from 5-ply natural maple, shaped with a medium concave to deliver balanced control and consistent response under pressure.',
                'image' => 'images/deck_size.jpeg',
                'is_active' => true,
            ],
            [
                'name' => 'Deck 8.0"',
                'size' => 8.00,
                'price' => 600000,
                'stock' => 8,
                'length' => 32.250,
                'width' => 8.000,
                'wheelbase' => 14.000,
                'nose' => 7.250,
                'tail' => 6.875,
                'description' => 'The deck is precision-crafted from 5-ply natural maple, shaped with a medium concave to deliver balanced control and consistent response under pressure.',
                'image' => 'images/deck_size.jpeg',
                'is_active' => true,
            ],
            [
                'name' => 'Deck 8.25"',
                'size' => 8.25,
                'price' => 650000,
                'stock' => 15,
                'length' => 32.375,
                'width' => 8.250,
                'wheelbase' => 14.250,
                'nose' => 7.250,
                'tail' => 6.875,
                'description' => 'The deck is precision-crafted from 5-ply natural maple, shaped with a medium concave to deliver balanced control and consistent response under pressure.',
                'image' => 'images/deck_size.jpeg',
                'is_active' => true,
            ],
            [
                'name' => 'Deck 8.5"',
                'size' => 8.50,
                'price' => 700000,
                'stock' => 3,
                'length' => 32.750,
                'width' => 8.500,
                'wheelbase' => 14.250,
                'nose' => 7.375,
                'tail' => 7.000,
                'description' => 'The deck is precision-crafted from 5-ply natural maple, shaped with a medium concave to deliver balanced control and consistent response under pressure.',
                'image' => 'images/deck_size.jpeg',
                'is_active' => true,
            ],
        ];

        foreach ($decks as $deck) {
            Deck::create($deck);
        }
    }
}
