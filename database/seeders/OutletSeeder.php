<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Outlet;
use App\Models\Brand;

class OutletSeeder extends Seeder
{
    public function run(): void
    {
        $kopi = Brand::where('brandName', 'Kopi Nusantara')->first();
        $burger = Brand::where('brandName', 'Burger Lokal')->first();

        Outlet::insert([
            [
                'brandId' => $kopi->brandId,
                'outletName' => 'Kopi Nusantara - Menteng',
                'picture' => 'outlets/kopi-menteng.jpg',
                'address' => 'Menteng, Jakarta Pusat',
                'latitude' => -6.1975,
                'longitude' => 106.8326,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brandId' => $kopi->brandId,
                'outletName' => 'Kopi Nusantara - Sudirman',
                'picture' => 'outlets/kopi-sudirman.jpg',
                'address' => 'Sudirman, Jakarta',
                'latitude' => -6.2088,
                'longitude' => 106.8229,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brand_id' => $burger->brandId,
                'outletName' => 'Burger Lokal - Kelapa Gading',
                'picture' => 'outlets/burger-gading.jpg',
                'address' => 'Kelapa Gading, Jakarta Utara',
                'latitude' => -6.1586,
                'longitude' => 106.9056,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
