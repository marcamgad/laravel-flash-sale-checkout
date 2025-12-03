<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;

class WebhookController extends Controller {
    public function handle(Request $request, PaymentService $payment) {
        $validated = $request->validate([
            'idempotency_key' => 'required|string',
            'order_id'        => 'required|integer|exists:orders,id',
            'status'          => 'required|in:success,fail'
        ]);

        $order = $payment->processWebhook(
            $validated['idempotency_key'], 
            $validated
        );

        return ['status' => $order->status];
    }
}
