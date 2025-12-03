<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Hold;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class HoldExpiryTest extends TestCase {
    use RefreshDatabase;

    public function test_expired_holds_release_stock() {
        $product = Product::create(['name'=>'x','stock'=>5,'price'=>100]);

        $hold = Hold::create([
            'product_id'=>$product->id,
            'qty'=>5,
            'expires_at'=>now()->subMinutes(1)
        ]);

        $this->get("/api/products/{$product->id}")
            ->assertJson(['stock'=>5]); // hold expired, released
    }
}
  