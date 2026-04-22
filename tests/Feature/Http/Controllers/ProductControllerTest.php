<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\ProductController
 */
final class ProductControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $products = Product::factory()->count(3)->create();

        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\ProductController::class,
            'store',
            \App\Http\Requests\ProductStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $barcode = fake()->word();
        $nama_barang = fake()->word();
        $category = Category::factory()->create();
        $supplier = Supplier::factory()->create();
        $harga_beli = fake()->numberBetween(-10000, 10000);
        $harga_jual = fake()->numberBetween(-10000, 10000);
        $stok = fake()->numberBetween(-10000, 10000);

        $response = $this->post(route('products.store'), [
            'barcode' => $barcode,
            'nama_barang' => $nama_barang,
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'harga_beli' => $harga_beli,
            'harga_jual' => $harga_jual,
            'stok' => $stok,
        ]);

        $products = Product::query()
            ->where('barcode', $barcode)
            ->where('nama_barang', $nama_barang)
            ->where('category_id', $category->id)
            ->where('supplier_id', $supplier->id)
            ->where('harga_beli', $harga_beli)
            ->where('harga_jual', $harga_jual)
            ->where('stok', $stok)
            ->get();
        $this->assertCount(1, $products);
        $product = $products->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $product = Product::factory()->create();

        $response = $this->get(route('products.show', $product));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\ProductController::class,
            'update',
            \App\Http\Requests\ProductUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $product = Product::factory()->create();
        $barcode = fake()->word();
        $nama_barang = fake()->word();
        $category = Category::factory()->create();
        $supplier = Supplier::factory()->create();
        $harga_beli = fake()->numberBetween(-10000, 10000);
        $harga_jual = fake()->numberBetween(-10000, 10000);
        $stok = fake()->numberBetween(-10000, 10000);

        $response = $this->put(route('products.update', $product), [
            'barcode' => $barcode,
            'nama_barang' => $nama_barang,
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'harga_beli' => $harga_beli,
            'harga_jual' => $harga_jual,
            'stok' => $stok,
        ]);

        $product->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($barcode, $product->barcode);
        $this->assertEquals($nama_barang, $product->nama_barang);
        $this->assertEquals($category->id, $product->category_id);
        $this->assertEquals($supplier->id, $product->supplier_id);
        $this->assertEquals($harga_beli, $product->harga_beli);
        $this->assertEquals($harga_jual, $product->harga_jual);
        $this->assertEquals($stok, $product->stok);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $product = Product::factory()->create();

        $response = $this->delete(route('products.destroy', $product));

        $response->assertNoContent();

        $this->assertModelMissing($product);
    }
}
