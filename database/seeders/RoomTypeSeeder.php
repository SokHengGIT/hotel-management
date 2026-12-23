<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Standard Single',
                'price_per_night' => 45.00,
                'max_guests' => 1,
                'bed_type' => 'Single',
                'description' => 'Compact modern room with city view, desk and high-speed Wi-Fi',
            ],
            [
                'name' => 'Superior Queen',
                'price_per_night' => 75.00,
                'max_guests' => 2,
                'bed_type' => 'Queen',
                'description' => 'Spacious room featuring a plush queen bed, rainfall shower and mini-bar',
            ],
            [
                'name' => 'Deluxe Twin',
                'price_per_night' => 95.00,
                'max_guests' => 2,
                'bed_type' => 'Twin',
                'description' => 'Two wide twin beds with private balcony and Mekong river breeze.',
            ],
            [
                'name' => 'Executive King Suite',
                'price_per_night' => 165.00,
                'max_guests' => 3,
                'bed_type' => 'King',
                'description' => 'Separate living area, panoramic skyline view, bathtub, and lounge access.',
            ],
            [
                'name' => 'Family Penthouse',
                'price_per_night' => 240.00,
                'max_guests' => 5,
                'bed_type' => '2 Kings',
                'description' => 'Top-floor suite with two bedrooms, kitchenette, and private terrace.',
            ],
        ];

        foreach($types as $type) {
            RoomType::create($type);
        }
    }
}
