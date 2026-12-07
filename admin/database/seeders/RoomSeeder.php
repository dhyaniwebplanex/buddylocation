<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Seed bookable rooms (meeting spaces + game table + printing).
     */
    public function run(): void
    {
        $rooms = [
            ['slug' => 'meeting', 'name' => 'Meeting', 'is_active' => true],
            ['slug' => 'executive', 'name' => 'Executive', 'is_active' => true],
            ['slug' => 'conference', 'name' => 'Conference', 'is_active' => true],
            ['slug' => 'game-table', 'name' => 'Game Table', 'is_active' => true],
            ['slug' => 'printing', 'name' => 'Printing', 'is_active' => true],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(
                ['slug' => $room['slug']],
                ['name' => $room['name'], 'is_active' => $room['is_active']]
            );
        }
    }
}
