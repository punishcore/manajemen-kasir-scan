<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\TransactionController
 */
final class TransactionControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_behaves_as_expected(): void
    {
        $transactions = Transaction::factory()->count(3)->create();

        $response = $this->get(route('transactions.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\TransactionController::class,
            'store',
            \App\Http\Requests\TransactionStoreRequest::class
        );
    }

    #[Test]
    public function store_saves(): void
    {
        $kode_transaksi = fake()->word();
        $user = User::factory()->create();
        $total_harga = fake()->numberBetween(-10000, 10000);
        $bayar = fake()->numberBetween(-10000, 10000);
        $kembalian = fake()->numberBetween(-10000, 10000);
        $metode_pembayaran = fake()->randomElement(/** enum_attributes **/);

        $response = $this->post(route('transactions.store'), [
            'kode_transaksi' => $kode_transaksi,
            'user_id' => $user->id,
            'total_harga' => $total_harga,
            'bayar' => $bayar,
            'kembalian' => $kembalian,
            'metode_pembayaran' => $metode_pembayaran,
        ]);

        $transactions = Transaction::query()
            ->where('kode_transaksi', $kode_transaksi)
            ->where('user_id', $user->id)
            ->where('total_harga', $total_harga)
            ->where('bayar', $bayar)
            ->where('kembalian', $kembalian)
            ->where('metode_pembayaran', $metode_pembayaran)
            ->get();
        $this->assertCount(1, $transactions);
        $transaction = $transactions->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function show_behaves_as_expected(): void
    {
        $transaction = Transaction::factory()->create();

        $response = $this->get(route('transactions.show', $transaction));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\TransactionController::class,
            'update',
            \App\Http\Requests\TransactionUpdateRequest::class
        );
    }

    #[Test]
    public function update_behaves_as_expected(): void
    {
        $transaction = Transaction::factory()->create();
        $kode_transaksi = fake()->word();
        $user = User::factory()->create();
        $total_harga = fake()->numberBetween(-10000, 10000);
        $bayar = fake()->numberBetween(-10000, 10000);
        $kembalian = fake()->numberBetween(-10000, 10000);
        $metode_pembayaran = fake()->randomElement(/** enum_attributes **/);

        $response = $this->put(route('transactions.update', $transaction), [
            'kode_transaksi' => $kode_transaksi,
            'user_id' => $user->id,
            'total_harga' => $total_harga,
            'bayar' => $bayar,
            'kembalian' => $kembalian,
            'metode_pembayaran' => $metode_pembayaran,
        ]);

        $transaction->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($kode_transaksi, $transaction->kode_transaksi);
        $this->assertEquals($user->id, $transaction->user_id);
        $this->assertEquals($total_harga, $transaction->total_harga);
        $this->assertEquals($bayar, $transaction->bayar);
        $this->assertEquals($kembalian, $transaction->kembalian);
        $this->assertEquals($metode_pembayaran, $transaction->metode_pembayaran);
    }


    #[Test]
    public function destroy_deletes_and_responds_with(): void
    {
        $transaction = Transaction::factory()->create();

        $response = $this->delete(route('transactions.destroy', $transaction));

        $response->assertNoContent();

        $this->assertModelMissing($transaction);
    }
}
