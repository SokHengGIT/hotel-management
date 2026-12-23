<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Hotel Admin',
            'email' => 'admin@grandhorizon.com',
            'password' => '123',
        ]);

        $this->call([
            RoomTypeSeeder::class,
            RoomSeeder::class,
        ]);
    }
}
