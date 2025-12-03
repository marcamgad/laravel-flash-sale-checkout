<?php

namespace App\Http\Controllers;

use App\Services\StockService;
use Illuminate\Http\Request;

class OrderController extends Controller {
    public function store(Request $request, StockService $stock) {
        $validated = $request->validate([
            'hold_id' => 'required|exists:holds,id',
        ]);

        $order = $stock->createOrder($validated['hold_id']);

        return $order;
    }
}
