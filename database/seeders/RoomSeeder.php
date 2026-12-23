<?php

namespace Database\Seeders;

use App\Models\RoomType;
use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use PhpParser\Node\Stmt\Foreach_;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $types = RoomType::pluck('id', 'name');

        $rooms = [
            ['room_type_id' => $types['Standard Single'],      'room_number' => '101', 'room_name' => 'Lotus Solo 101',      'floor' => 1, 'status' => 'available',   'notes' => 'Near lobby elevator'],
            ['room_type_id' => $types['Standard Single'],      'room_number' => '102', 'room_name' => 'Lotus Solo 102',      'floor' => 1, 'status' => 'occupied',    'notes' => 'Late checkout requested'],
            ['room_type_id' => $types['Superior Queen'],       'room_number' => '201', 'room_name' => 'Garden Queen 201',    'floor' => 2, 'status' => 'available',   'notes' => 'Poolside facing'],
            ['room_type_id' => $types['Superior Queen'],       'room_number' => '202', 'room_name' => 'Garden Queen 202',    'floor' => 2, 'status' => 'occupied',    'notes' => null],
            ['room_type_id' => $types['Superior Queen'],       'room_number' => '203', 'room_name' => 'Garden Queen 203',    'floor' => 2, 'status' => 'maintenance', 'notes' => 'AC filter replacement'],
            ['room_type_id' => $types['Deluxe Twin'],          'room_number' => '301', 'room_name' => 'River Twin 301',      'floor' => 3, 'status' => 'available',   'notes' => 'Corner balcony'],
            ['room_type_id' => $types['Deluxe Twin'],          'room_number' => '302', 'room_name' => 'River Twin 302',      'floor' => 3, 'status' => 'occupied',    'notes' => 'Extra pillows provided'],
            ['room_type_id' => $types['Deluxe Twin'],          'room_number' => '303', 'room_name' => 'River Twin 303',      'floor' => 3, 'status' => 'available',   'notes' => null],
            ['room_type_id' => $types['Executive King Suite'], 'room_number' => '401', 'room_name' => 'Horizon Suite 401',   'floor' => 4, 'status' => 'available',   'notes' => 'VIP welcome fruit ready'],
            ['room_type_id' => $types['Executive King Suite'], 'room_number' => '402', 'room_name' => 'Horizon Suite 402',   'floor' => 4, 'status' => 'occupied',    'notes' => 'Corporate guest stay'],
            ['room_type_id' => $types['Family Penthouse'],     'room_number' => '501', 'room_name' => 'Mekong Penthouse',    'floor' => 5, 'status' => 'available',   'notes' => 'Full terrace prepared'],
            ['room_type_id' => $types['Family Penthouse'],     'room_number' => '502', 'room_name' => 'Skyline Penthouse',   'floor' => 5, 'status' => 'maintenance', 'notes' => 'Deep carpet cleaning'],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
