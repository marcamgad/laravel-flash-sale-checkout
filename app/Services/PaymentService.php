<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentLog;
use Illuminate\Support\Facades\DB;

class PaymentService {

    public function processWebhook(string $key, array $payload): Order {
        return DB::transaction(function () use ($key, $payload) {

            // Detect duplicate webhook
            $existing = PaymentLog::where('idempotency_key', $key)->first();
            if ($existing) {
                return Order::find($existing->order_id);
            }

            $orderId = $payload['order_id'];
            $status  = $payload['status']; // "success" | "fail"

            $order = Order::lockForUpdate()->findOrFail($orderId);

            // Save idempotency record
            PaymentLog::create([
                'idempotency_key' => $key,
                'order_id'        => $order->id,
                'payload'         => $payload,
            ]);

            if ($status === 'success') {
                $order->update(['status' => 'paid']);
            } else {
                $order->update(['status' => 'cancelled']);

                // release hold if failure
                $order->hold->delete();
            }

            return $order;
        });
    }
}
