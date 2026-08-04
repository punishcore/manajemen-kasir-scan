<?php

namespace App\Modules\Inventory\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Modules\Inventory\Requests\StockAdjustmentRequest;
use App\Modules\Inventory\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StockController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService) {}

    public function index(Request $request): Response
    {
        $products = Product::with('category')
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', "%{$request->input('search')}%"))
            ->orderBy('stock')
            ->paginate(20);

        return Inertia::render('Inventory/Index', [
            'products' => $products,
            'filters'  => $request->only(['search']),
        ]);
    }

    public function movements(Product $product): Response
    {
        return Inertia::render('Inventory/Movements', [
            'product'   => $product,
            'movements' => $this->inventoryService->history($product->id),
        ]);
    }

    public function adjust(StockAdjustmentRequest $request): JsonResponse|RedirectResponse
    {
        try {
            $this->inventoryService->adjust(
                $request->validated(),
                $request->user()->id,
            );

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Stok berhasil diperbarui.']);
            }

            return redirect()->back()->with('success', 'Stok berhasil diperbarui.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'errors' => $e->errors()], 422);
            }

            return redirect()->back()->withErrors($e->errors());
        }
    }
}
