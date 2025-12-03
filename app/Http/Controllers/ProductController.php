<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\StockService;

class ProductController extends Controller {
    public function show(Product $product, StockService $stock) {
        return [
            'id'       => $product->id,
            'price'    => $product->price,
            'stock'    => $stock->getAvailableStock($product),
        ];
    }
}
