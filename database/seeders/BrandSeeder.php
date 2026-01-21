<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        Brand::insert([
            [
                'brandName' => 'Kopi Nusantara',
                'logo' => 'logos/kopi-nusantara.png',
                'banner' => 'banners/kopi-nusantara.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brandName' => 'Burger Lokal',
                'logo' => 'logos/burger-lokal.png',
                'banner' => 'banners/burger-lokal.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
