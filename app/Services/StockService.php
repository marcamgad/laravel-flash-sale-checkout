<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Hold;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockService {

    // Remove expired holds BEFORE reading stock
    public function getAvailableStock(Product $product): int {
        $this->releaseExpiredHolds($product->id);
        $reserved = Hold::where('product_id', $product->id)
                        ->where('expires_at', '>', now())
                        ->where('used', false)
                        ->sum('qty');
        return $product->stock - $reserved;
    }

    // Release expired holds and free stock
    public function releaseExpiredHolds(int $productId): void {
        Hold::where('product_id', $productId)
            ->where('expires_at', '<=', now())
            ->where('used', false)
            ->delete();
    }

    // Atomic create hold
    public function createHold(int $productId, int $qty): Hold {
        return DB::transaction(function () use ($productId, $qty) {
            $product = Product::lockForUpdate()->findOrFail($productId);

            // Release expired holds before new reservation
            $this->releaseExpiredHolds($productId);

            $available = $this->getAvailableStock($product);

            if ($available < $qty) {
                throw new \Exception("Insufficient stock");
            }

            return Hold::create([
                'product_id' => $productId,
                'qty'        => $qty,
                'expires_at' => now()->addMinutes(2),
            ]);
        });
    }

    // Atomic checkout – hold must be valid
    public function createOrder(int $holdId) {
        return DB::transaction(function () use ($holdId) {

            $hold = Hold::lockForUpdate()->findOrFail($holdId);

            if ($hold->used) {
                throw new \Exception("Hold already used");
            }
            if ($hold->isExpired()) {
                throw new \Exception("Hold expired");
            }

            // mark hold used
            $hold->update(['used' => true]);

            return \App\Models\Order::create([
                'hold_id' => $hold->id,
                'status'  => 'pending'
            ]);
        });
    }
}
