<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Place;

class PlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Place::create([
            'placeName'      => 'Monas Jakarta',
            'latitude'  => -6.218335,
            'longitude' => 106.802216,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
