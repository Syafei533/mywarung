<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Warung',
            'email' => 'admin@mywarung.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'phone' => '08123456789',
        ]);

        User::create([
            'name' => 'Kasir Warung',
            'email' => 'kasir@mywarung.com',
            'password' => bcrypt('password'),
            'role' => 'kasir',
            'phone' => '08123456780',
        ]);

        $categories = [
            ['name' => 'Makanan Ringan', 'description' => 'Camilan, snack, keripik, dll'],
            ['name' => 'Minuman', 'description' => 'Minuman ringan, kopi, teh, dll'],
            ['name' => 'Sembako', 'description' => 'Beras, minyak, gula, tepung, dll'],
            ['name' => 'Kebutuhan Rumah Tangga', 'description' => 'Sabun, deterjen, peralatan mandi'],
            ['name' => 'Lainnya', 'description' => 'Rokok, pulsa, dan lain-lain'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $products = [
            ['category_id' => 1, 'name' => 'Keripik Singkong', 'price' => 5000, 'stock' => 50, 'barcode' => '8991001001001'],
            ['category_id' => 1, 'name' => 'Biskuit Roma', 'price' => 7500, 'stock' => 40, 'barcode' => '8991001001002'],
            ['category_id' => 1, 'name' => 'Wafer Nabati', 'price' => 10000, 'stock' => 30, 'barcode' => '8991001001003'],
            ['category_id' => 2, 'name' => 'Air Mineral 600ml', 'price' => 3000, 'stock' => 100, 'barcode' => '8991001001004'],
            ['category_id' => 2, 'name' => 'Kopi Sachet', 'price' => 2000, 'stock' => 80, 'barcode' => '8991001001005'],
            ['category_id' => 2, 'name' => 'Teh Botol', 'price' => 5000, 'stock' => 60, 'barcode' => '8991001001006'],
            ['category_id' => 3, 'name' => 'Beras 5kg', 'price' => 65000, 'stock' => 20, 'barcode' => '8991001001007'],
            ['category_id' => 3, 'name' => 'Minyak Goreng 1L', 'price' => 15000, 'stock' => 25, 'barcode' => '8991001001008'],
            ['category_id' => 3, 'name' => 'Gula Pasir 1kg', 'price' => 14000, 'stock' => 30, 'barcode' => '8991001001009'],
            ['category_id' => 3, 'name' => 'Tepung Terigu 1kg', 'price' => 12000, 'stock' => 15, 'barcode' => '8991001001010'],
            ['category_id' => 4, 'name' => 'Sabun Mandi', 'price' => 4000, 'stock' => 40, 'barcode' => '8991001001011'],
            ['category_id' => 4, 'name' => 'Deterjen 500g', 'price' => 10000, 'stock' => 20, 'barcode' => '8991001001012'],
            ['category_id' => 4, 'name' => 'Pasta Gigi', 'price' => 8000, 'stock' => 35, 'barcode' => '8991001001013'],
            ['category_id' => 5, 'name' => 'Rokok A 16', 'price' => 25000, 'stock' => 30, 'barcode' => '8991001001014'],
            ['category_id' => 5, 'name' => 'Pulsa 10rb', 'price' => 11000, 'stock' => 50, 'barcode' => '8991001001015'],
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }
    }
}
