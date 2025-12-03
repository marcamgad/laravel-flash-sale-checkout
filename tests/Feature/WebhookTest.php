<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Hold;
use App\Models\Order;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WebhookTest extends TestCase {
    use RefreshDatabase;

    public function test_webhook_is_idempotent() {
        $product = Product::create(['name'=>'xx','stock'=>1,'price'=>10]);

        $hold = Hold::create([
            'product_id'=>$product->id,
            'qty'=>1,
            'expires_at'=>now()->addMinutes(2),
            'used'=>1
        ]);

        $order = Order::create(['hold_id'=>$hold->id]);

        $payload = [
            'idempotency_key'=>'abc123',
            'order_id'=>$order->id,
            'status'=>'success'
        ];

        // first call
        $this->post('/api/payments/webhook', $payload)
            ->assertJson(['status'=>'paid']);

        // duplicate
        $this->post('/api/payments/webhook', $payload)
            ->assertJson(['status'=>'paid']);
    }
}
