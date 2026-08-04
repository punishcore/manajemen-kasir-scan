<?php

namespace App\Modules\Catalog\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Modules\Catalog\Requests\StoreProductRequest;
use App\Modules\Catalog\Requests\UpdateProductRequest;
use App\Modules\Catalog\Services\BarcodeService;
use App\Modules\Catalog\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly BarcodeService $barcodeService,
    ) {}

    public function index(Request $request): Response
    {
        $products = $this->productService->list(
            search: $request->string('search')->value(),
            categoryId: $request->integer('category_id') ?: null,
            isActive: $request->has('is_active') ? $request->boolean('is_active') : null,
        );

        return Inertia::render('Products/Index', [
            'products'   => $products,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'filters'    => $request->only(['search', 'category_id', 'is_active']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Products/Form', [
            'categories'       => Category::orderBy('name')->get(['id', 'name']),
            'generatedBarcode' => $this->barcodeService->generateUniqueBarcode(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->hasFile('image') ? $request->file('image') : null;
        unset($data['image']);

        $this->productService->create($data, $image);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): Response
    {
        return Inertia::render('Products/Form', [
            'product'    => $product->load('category'),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->hasFile('image') ? $request->file('image') : null;
        unset($data['image']);

        $this->productService->update($product, $data, $image);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->productService->delete($product);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * API endpoint: lookup product by barcode for POS.
     */
    public function lookup(Request $request): JsonResponse
    {
        $barcode = $request->string('barcode')->value();

        if (! $this->barcodeService->isValidFormat($barcode)) {
            return response()->json(['success' => false, 'message' => 'Format barcode tidak valid.'], 422);
        }

        $product = $this->productService->findByBarcode($barcode);

        if (! $product) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan.'], 404);
        }

        if ($product->stock <= 0) {
            return response()->json(['success' => false, 'message' => 'Stok produk habis.'], 422);
        }

        return response()->json(['success' => true, 'data' => $product->load('category')]);
    }

    /**
     * Generate a fresh unique barcode (for the product form).
     */
    public function generateBarcode(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => ['barcode' => $this->barcodeService->generateUniqueBarcode()],
        ]);
    }
}
