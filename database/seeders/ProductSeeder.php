<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Brand;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $kopi = Brand::where('brandName', 'Kopi Nusantara')->first();
        $burger = Brand::where('brandName', 'Burger Lokal')->first();

        Product::insert([
            [
                'brandId' => $kopi->brandId,
                'productName' => 'Kopi Hitam',
                'picture' => 'products/kopi-hitam.jpg',
                'price' => 18000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brandId' => $kopi->brandId,
                'productName' => 'Kopi Susu',
                'picture' => 'products/kopi-susu.jpg',
                'price' => 22000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brandId' => $burger->brandId,
                'productName' => 'Cheese Burger',
                'picture' => 'products/cheese-burger.jpg',
                'price' => 35000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'brandId' => $burger->brandId,
                'productName' => 'Double Beef Burger',
                'picture' => 'products/double-beef.jpg',
                'price' => 45000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
