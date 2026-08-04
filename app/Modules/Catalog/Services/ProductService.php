<?php

namespace App\Modules\Catalog\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function __construct(private readonly BarcodeService $barcodeService) {}

    /**
     * Paginated product list with filters.
     *
     * @return LengthAwarePaginator<Product>
     */
    public function list(
        ?string $search = null,
        ?int $categoryId = null,
        ?bool $isActive = null,
        int $perPage = 15,
    ): LengthAwarePaginator {
        return Product::with('category')
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('barcode', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%"))
            ->when($categoryId !== null, fn ($q) => $q->where('category_id', $categoryId))
            ->when($isActive !== null, fn ($q) => $q->where('is_active', $isActive))
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Find a product by barcode (for POS lookup).
     */
    public function findByBarcode(string $barcode): ?Product
    {
        return Product::where('barcode', $barcode)->where('is_active', true)->first();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data, ?UploadedFile $image = null): Product
    {
        return DB::transaction(function () use ($data, $image) {
            if ($image) {
                $data['image_path'] = $this->storeImage($image);
            }

            return Product::create($data);
        });
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(Product $product, array $data, ?UploadedFile $image = null): Product
    {
        return DB::transaction(function () use ($product, $data, $image) {
            if ($image) {
                // Delete old image
                if ($product->image_path) {
                    Storage::disk('local')->delete($product->image_path);
                }
                $data['image_path'] = $this->storeImage($image);
            }

            $product->update($data);

            // If stock changed manually, record adjustment movement
            if (isset($data['stock']) && $data['stock'] != $product->getOriginal('stock')) {
                $diff = (int) $data['stock'] - (int) $product->getOriginal('stock');
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id'    => auth()->id(),
                    'type'       => 'adjustment',
                    'quantity'   => $diff,
                    'note'       => 'Penyesuaian stok dari form produk',
                    'created_at' => now(),
                ]);
            }

            return $product->fresh();
        });
    }

    public function delete(Product $product): void
    {
        // If product has been in transactions, just deactivate
        if ($product->transactionItems()->exists()) {
            $product->update(['is_active' => false]);
        } else {
            if ($product->image_path) {
                Storage::disk('local')->delete($product->image_path);
            }
            $product->delete();
        }
    }

    private function storeImage(UploadedFile $file): string
    {
        // Generate random filename to prevent path traversal
        $ext = $file->getClientOriginalExtension();
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;

        return $file->storeAs('products', $filename, 'local');
    }
}
