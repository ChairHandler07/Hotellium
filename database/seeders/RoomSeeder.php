<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'room_title' => 'Tagaytay Premier Suite',
                'description' => 'Experience breathtaking views of Taal Volcano from this luxurious suite. Features a private balcony, king-sized bed, and a jacuzzi. Perfect for couples seeking a romantic getaway.',
                'price' => '8500',
                'wifi' => 'yes',
                'room_type' => 'Deluxe',
                'max_guests' => 3,
                'phone' => '09171234501',
                'image' => 'tagaytay.jpg',
            ],
            [
                'room_title' => 'Boracay Beachfront Room',
                'description' => 'Wake up to the sound of waves in this premium beachfront room. Direct access to white sand beach, queen-sized bed, and hammock on your private terrace.',
                'price' => '6200',
                'wifi' => 'yes',
                'room_type' => 'Premium',
                'max_guests' => 2,
                'phone' => '09171234502',
                'image' => 'boracay.jpg',
            ],
            [
                'room_title' => 'Palawan Executive Suite',
                'description' => 'Overlooking the stunning lagoons of El Nido, this executive suite offers spacious living areas, a minibar, and floor-to-ceiling windows with panoramic island views.',
                'price' => '9800',
                'wifi' => 'yes',
                'room_type' => 'Deluxe',
                'max_guests' => 4,
                'phone' => '09171234503',
                'image' => 'palawan.jpg',
            ],
            [
                'room_title' => 'Banaue Rice Terraces View',
                'description' => 'A cozy room with a view of the UNESCO World Heritage rice terraces. Features native Ifugao-inspired decor, twin beds, and a shared balcony.',
                'price' => '3500',
                'wifi' => 'no',
                'room_type' => 'Regular',
                'max_guests' => 2,
                'phone' => '09171234504',
                'image' => 'banaue.jpg',
            ],
            [
                'room_title' => 'Cebu City Penthouse',
                'description' => 'The ultimate urban luxury. Located on the top floor with 360° city views, featuring a private pool, king-sized bed, and butler service.',
                'price' => '7500',
                'wifi' => 'yes',
                'room_type' => 'Premium',
                'max_guests' => 3,
                'phone' => '09171234505',
                'image' => 'cebu.jpg',
            ],
            [
                'room_title' => 'Siargao Surf Lodge',
                'description' => 'Perfect for surf enthusiasts. A laid-back room with surfboard storage, outdoor shower, and a short walk to Cloud 9. Queen bed, tropical garden views.',
                'price' => '2800',
                'wifi' => 'yes',
                'room_type' => 'Regular',
                'max_guests' => 2,
                'phone' => '09171234506',
                'image' => 'siargao.jpg',
            ],
            [
                'room_title' => 'Manila Bay Sunset Suite',
                'description' => 'Watch the world-famous Manila Bay sunset from your window. This deluxe suite offers a king bed, modern Filipino art, and a wet bar.',
                'price' => '5500',
                'wifi' => 'yes',
                'room_type' => 'Deluxe',
                'max_guests' => 2,
                'phone' => '09171234507',
                'image' => 'manila.jpg',
            ],
            [
                'room_title' => 'Baguio Mountain Lodge',
                'description' => 'Escape the heat in this pine-scented mountain retreat. Features a fireplace, wooden interiors, king bed, and a view of the Cordillera mountains.',
                'price' => '4200',
                'wifi' => 'yes',
                'room_type' => 'Premium',
                'max_guests' => 3,
                'phone' => '09171234508',
                'image' => 'baguio.jpg',
            ],
            [
                'room_title' => 'Bohol Panorama Room',
                'description' => 'Overlooking the famous Chocolate Hills, this room offers a unique experience with floor-to-ceiling glass walls, queen bed, and outdoor infinity pool access.',
                'price' => '3200',
                'wifi' => 'yes',
                'room_type' => 'Regular',
                'max_guests' => 2,
                'phone' => '09171234509',
                'image' => 'bohol.jpg',
            ],
            [
                'room_title' => 'Davao Presidential Suite',
                'description' => 'The pinnacle of luxury. Two bedrooms, a living room, dining area, private jacuzzi, and a dedicated concierge. Overlooking Mount Apo, the highest peak in the Philippines.',
                'price' => '12000',
                'wifi' => 'yes',
                'room_type' => 'Deluxe',
                'max_guests' => 4,
                'phone' => '09171234510',
                'image' => 'davao.jpg',
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
