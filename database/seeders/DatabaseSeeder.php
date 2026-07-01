<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Booking;
use App\Models\Review;
use App\Models\ContactInquiry;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'phone' => '00000000000',
            'usertype' => 'admin',
        ]);

        $users = [];
        $userNames = [
            ['Maria Santos', 'maria@email.com', '09181234501'],
            ['Jose Rizal', 'jose@email.com', '09181234502'],
            ['Ana Gonzales', 'ana@email.com', '09181234503'],
            ['Pedro Reyes', 'pedro@email.com', '09181234504'],
            ['Luisa Mercado', 'luisa@email.com', '09181234505'],
        ];

        foreach ($userNames as $name) {
            $users[] = User::create([
                'name' => $name[0],
                'email' => $name[1],
                'password' => bcrypt('password'),
                'phone' => $name[2],
                'usertype' => 'user',
            ]);
        }

        $this->call(RoomSeeder::class);
    }
}
