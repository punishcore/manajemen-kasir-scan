<?php

namespace App\Modules\Sales\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    /**
     * Process a checkout atomically.
     *
     * @param array{items: array<array{product_id: int, qty: int, discount?: float}>, payment_method: string, paid_amount: float} $data
     */
    public function checkout(array $data, int $userId): Transaction
    {
        return DB::transaction(function () use ($data, $userId) {
            $productIds = array_column($data['items'], 'product_id');

            // Lock rows to prevent concurrent stock race conditions
            $products = Product::whereIn('id', $productIds)
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lineItems = [];
            $subtotal  = 0;

            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => ["Produk ID {$item['product_id']} tidak ditemukan atau nonaktif."],
                    ]);
                }

                if ($product->stock < $item['qty']) {
                    throw ValidationException::withMessages([
                        'items' => ["Stok '{$product->name}' tidak mencukupi (tersedia: {$product->stock})."],
                    ]);
                }

                $lineSubtotal = $product->sell_price * $item['qty'];
                $discount     = min((float) ($item['discount'] ?? 0), $lineSubtotal);
                $lineTotal    = $lineSubtotal - $discount;

                $lineItems[] = compact('product', 'discount', 'lineTotal', 'lineSubtotal') + ['qty' => $item['qty']];
                $subtotal   += $lineSubtotal;
            }

            $discountTotal = array_sum(array_column($lineItems, 'discount'));
            $grandTotal    = $subtotal - $discountTotal;

            // Server-side validate paid_amount for cash
            $paidAmount = (float) ($data['paid_amount'] ?? 0);
            if ($data['payment_method'] === 'cash') {
                if ($paidAmount < $grandTotal) {
                    throw ValidationException::withMessages([
                        'paid_amount' => ['Nominal pembayaran kurang dari total transaksi.'],
                    ]);
                }
            } else {
                $paidAmount = $grandTotal;
            }

            $changeAmount = $data['payment_method'] === 'cash'
                ? max(0.0, $paidAmount - $grandTotal)
                : 0.0;

            $transaction = Transaction::create([
                'transaction_code' => $this->generateCode(),
                'user_id'          => $userId,
                'subtotal'         => $subtotal,
                'discount_total'   => $discountTotal,
                'grand_total'      => $grandTotal,
                'payment_method'   => $data['payment_method'],
                'paid_amount'      => $paidAmount,
                'change_amount'    => $changeAmount,
                'status'           => 'completed',
            ]);

            foreach ($lineItems as $line) {
                /** @var Product $product */
                $product = $line['product'];

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $product->id,
                    'product_name'   => $product->name,
                    'price'          => $product->sell_price,
                    'qty'            => $line['qty'],
                    'discount'       => $line['discount'],
                    'line_total'     => $line['lineTotal'],
                ]);

                $product->decrement('stock', $line['qty']);

                StockMovement::create([
                    'product_id'   => $product->id,
                    'user_id'      => $userId,
                    'type'         => 'sale',
                    'quantity'     => -$line['qty'],
                    'reference_id' => $transaction->id,
                    'note'         => "Penjualan {$transaction->transaction_code}",
                    'created_at'   => now(),
                ]);
            }

            return $transaction->load('items');
        });
    }

    private function generateCode(): string
    {
        $date  = now()->format('Ymd');
        $count = Transaction::whereDate('created_at', today())->count() + 1;

        return sprintf('TRX-%s-%04d', $date, $count);
    }
}
