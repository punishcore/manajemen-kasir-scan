<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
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
            'barcode' => ['required', 'string', 'unique:products,barcode'],
            'nama_barang' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'harga_beli' => ['required', 'integer'],
            'harga_jual' => ['required', 'integer'],
            'stok' => ['required', 'integer'],
            'garansi_bulan' => ['nullable', 'integer'],
        ];
    }
}
