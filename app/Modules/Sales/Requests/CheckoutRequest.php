<?php

namespace App\Modules\Sales\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'items'                  => ['required', 'array', 'min:1'],
            'items.*.product_id'     => ['required', 'integer', 'exists:products,id'],
            'items.*.qty'            => ['required', 'integer', 'min:1'],
            'items.*.discount'       => ['sometimes', 'numeric', 'min:0'],
            'payment_method'         => ['required', 'in:cash,non_cash'],
            'paid_amount'            => ['required_if:payment_method,cash', 'numeric', 'min:0'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'items.required'              => 'Keranjang belanja kosong.',
            'items.*.product_id.exists'   => 'Produk tidak ditemukan.',
            'items.*.qty.min'             => 'Jumlah item harus minimal 1.',
            'payment_method.in'           => 'Metode pembayaran tidak valid.',
            'paid_amount.required_if'     => 'Nominal pembayaran wajib diisi untuk transaksi tunai.',
            'paid_amount.min'             => 'Nominal pembayaran tidak boleh negatif.',
        ];
    }
}
