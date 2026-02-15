<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserType;
use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
{
    $types = [
        ['type_id' => 1, 'name' => 'Admin'],
        ['type_id' => 2, 'name' => 'Employee'],
        ['type_id' => 3, 'name' => 'User'],
    ];

    foreach ($types as $type) {
        Usertype::create($type);
    }

    $rooms =[
        ['number_of_beds' => 1, 'price_per_night' => 150, 'floor' => 1],
        ['number_of_beds' => 2, 'price_per_night' => 235, 'floor' => 2],
        ['number_of_beds' => 1, 'price_per_night' => 280, 'floor' => 3],
        ['number_of_beds' => 3, 'price_per_night' => 255, 'floor' => 2],
        ['number_of_beds' => 3, 'price_per_night' => 300, 'floor' => 3],        
    ];

    foreach ($rooms as $room) {
        Room::create($room);
    }
}

}