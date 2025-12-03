<?php

namespace App\Http\Controllers;

use App\Services\StockService;
use Illuminate\Http\Request;

class HoldController extends Controller {
    public function store(Request $request, StockService $stock) {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $hold = $stock->createHold($validated['product_id'], $validated['qty']);

        return [
            'hold_id' => $hold->id,
            'expires_at' => $hold->expires_at
        ];
    }
}
