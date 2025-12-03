<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder {
    public function run() {
        Product::create([
            'name' => 'Flash Sale Test Product',
            'stock' => 50,
            'price' => 1999
        ]);
    }
}
