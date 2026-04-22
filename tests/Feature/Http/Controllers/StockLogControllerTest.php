<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\StockLogController
 */
final class StockLogControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $stockLogs = StockLog::factory()->count(3)->create();

        $response = $this->get(route('stock-logs.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\StockLogController::class,
            'store',
            \App\Http\Requests\StockLogStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $product = Product::factory()->create();
        $tipe = fake()->randomElement(/** enum_attributes **/);
        $jumlah = fake()->numberBetween(-10000, 10000);

        $response = $this->post(route('stock-logs.store'), [
            'product_id' => $product->id,
            'tipe' => $tipe,
            'jumlah' => $jumlah,
        ]);

        $stockLogs = StockLog::query()
            ->where('product_id', $product->id)
            ->where('tipe', $tipe)
            ->where('jumlah', $jumlah)
            ->get();
        $this->assertCount(1, $stockLogs);
        $stockLog = $stockLogs->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $stockLog = StockLog::factory()->create();

        $response = $this->get(route('stock-logs.show', $stockLog));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\StockLogController::class,
            'update',
            \App\Http\Requests\StockLogUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $stockLog = StockLog::factory()->create();
        $product = Product::factory()->create();
        $tipe = fake()->randomElement(/** enum_attributes **/);
        $jumlah = fake()->numberBetween(-10000, 10000);

        $response = $this->put(route('stock-logs.update', $stockLog), [
            'product_id' => $product->id,
            'tipe' => $tipe,
            'jumlah' => $jumlah,
        ]);

        $stockLog->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($product->id, $stockLog->product_id);
        $this->assertEquals($tipe, $stockLog->tipe);
        $this->assertEquals($jumlah, $stockLog->jumlah);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $stockLog = StockLog::factory()->create();

        $response = $this->delete(route('stock-logs.destroy', $stockLog));

        $response->assertNoContent();

        $this->assertModelMissing($stockLog);
    }
}
