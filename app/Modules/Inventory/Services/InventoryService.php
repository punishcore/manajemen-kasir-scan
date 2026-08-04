<?php

namespace App\Modules\Inventory\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    /**
     * Record a stock-in (restock) or manual adjustment.
     *
     * @param array{product_id: int, type: string, quantity: int, note?: string} $data
     */
    public function adjust(array $data, int $userId): StockMovement
    {
        return DB::transaction(function () use ($data, $userId) {
            /** @var Product $product */
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            $qty = (int) $data['quantity'];

            // For 'out' adjustments that would make stock go negative, block it
            if ($product->stock + $qty < 0) {
                throw ValidationException::withMessages([
                    'quantity' => ["Stok tidak cukup. Stok saat ini: {$product->stock}."],
                ]);
            }

            $product->increment('stock', $qty);

            return StockMovement::create([
                'product_id' => $product->id,
                'user_id'    => $userId,
                'type'       => $data['type'],
                'quantity'   => $qty,
                'note'       => $data['note'] ?? null,
                'created_at' => now(),
            ]);
        });
    }

    /**
     * Get movement history for a product.
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator<StockMovement>
     */
    public function history(int $productId, int $perPage = 20)
    {
        return StockMovement::with('user')
            ->where('product_id', $productId)
            ->latest()
            ->paginate($perPage);
    }
}
