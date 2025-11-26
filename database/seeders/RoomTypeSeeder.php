<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $roomTypes = [
            [
                'name' => 'Standard Single',
                'description' => 'Comfortable single room with essential amenities. Perfect for solo travelers.',
                'base_price' => 3000.00,
                'capacity' => 1,
                'amenities' => json_encode(['WiFi', 'TV', 'Air Conditioning', 'Private Bathroom']),
            ],
            [
                'name' => 'Standard Double',
                'description' => 'Spacious double room with a comfortable queen-size bed.',
                'base_price' => 4500.00,
                'capacity' => 2,
                'amenities' => json_encode(['WiFi', 'TV', 'Air Conditioning', 'Private Bathroom', 'Mini Fridge']),
            ],
            [
                'name' => 'Deluxe Room',
                'description' => 'Luxurious room with premium amenities and city view.',
                'base_price' => 7000.00,
                'capacity' => 2,
                'amenities' => json_encode(['WiFi', 'Smart TV', 'Air Conditioning', 'Private Bathroom', 'Mini Bar', 'City View', 'Work Desk']),
            ],
            [
                'name' => 'Executive Suite',
                'description' => 'Premium suite with separate living area and premium services.',
                'base_price' => 12000.00,
                'capacity' => 3,
                'amenities' => json_encode(['WiFi', 'Smart TV', 'Air Conditioning', 'Luxury Bathroom', 'Mini Bar', 'City View', 'Work Desk', 'Living Area', 'Room Service']),
            ],
            [
                'name' => 'Family Suite',
                'description' => 'Large suite perfect for families with multiple beds.',
                'base_price' => 10000.00,
                'capacity' => 4,
                'amenities' => json_encode(['WiFi', 'TV', 'Air Conditioning', 'Private Bathroom', 'Mini Fridge', 'Multiple Beds', 'Extra Space']),
            ],
            [
                'name' => 'Presidential Suite',
                'description' => 'The ultimate luxury experience with panoramic views and exclusive services.',
                'base_price' => 20000.00,
                'capacity' => 4,
                'amenities' => json_encode(['WiFi', 'Smart TV', 'Air Conditioning', 'Luxury Bathroom', 'Full Bar', 'Panoramic View', 'Work Desk', 'Living Area', 'Dining Area', 'Butler Service', 'Jacuzzi']),
            ],
        ];

        foreach ($roomTypes as $roomType) {
            RoomType::create($roomType);
        }
    }
}