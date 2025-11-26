<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\RoomType;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch all room types
        $roomTypes = RoomType::all();

        if ($roomTypes->isEmpty()) {
            $this->command->info('No RoomTypes found. Please seed RoomTypes first.');
            return;
        }

        // Create 5 rooms for each room type
        foreach ($roomTypes as $index => $roomType) {
            $floor = floor($index / 2) + 1; // distribute rooms across floors

            for ($i = 1; $i <= 5; $i++) {
                $roomNumber = ($floor * 100) + ($index * 10) + $i;

                Room::create([
                    'room_type_id' => $roomType->id,
                    'room_number' => (string) $roomNumber,
                    'floor' => (string) $floor,
                    'status' => 'available',
                    'notes' => null,
                ]);
            }
        }

        // Optional: create rooms with different statuses for demo
        Room::create([
            'room_type_id' => $roomTypes->first()->id,
            'room_number' => '901',
            'floor' => '9',
            'status' => 'maintenance',
            'notes' => 'Air conditioning needs repair',
        ]);

        Room::create([
            'room_type_id' => $roomTypes->first()->id,
            'room_number' => '902',
            'floor' => '9',
            'status' => 'cleaning',
            'notes' => 'Deep cleaning in progress',
        ]);

        $this->command->info('Rooms seeded successfully!');
    }
}
