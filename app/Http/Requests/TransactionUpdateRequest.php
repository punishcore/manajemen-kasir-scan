<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransactionUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'kode_transaksi' => ['required', 'string', 'unique:transactions,kode_transaksi'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'total_harga' => ['required', 'integer'],
            'bayar' => ['required', 'integer'],
            'kembalian' => ['required', 'integer'],
            'metode_pembayaran' => ['required', 'in:cash,qris,transfer'],
        ];
    }
}
