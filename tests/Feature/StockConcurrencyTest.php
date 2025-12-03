<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StockConcurrencyTest extends TestCase {
    use RefreshDatabase;

    public function test_parallel_holds_do_not_oversell() {
        $product = Product::create(['name'=>'x','stock'=>10, 'price'=>100]);

        $results = collect();

        // simulate 20 parallel fighters for 1 stock each
        for ($i=0; $i<20; $i++) {
            $results->push(
                \Illuminate\Support\Facades\Http::post('/api/holds', [
                    'product_id'=>$product->id,
                    'qty'=>1
                ])->json()
            );
        }

        // count successful holds
        $successful = Hold::count();

        $this->assertEquals(10, $successful);
    }
}
