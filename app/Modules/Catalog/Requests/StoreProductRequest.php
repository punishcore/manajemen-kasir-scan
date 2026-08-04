<?php

namespace App\Modules\Catalog\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name'                => ['required', 'string', 'max:255', 'regex:/^[^<>]+$/'],
            'barcode'             => ['required', 'string', 'regex:/^[A-Za-z0-9\-_]{4,64}$/', 'unique:products,barcode'],
            'barcode_type'        => ['required', 'in:barcode,qr'],
            'sku'                 => ['nullable', 'string', 'max:64', 'unique:products,sku'],
            'category_id'         => ['nullable', 'integer', 'exists:categories,id'],
            'purchase_price'      => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'sell_price'          => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'stock'               => ['required', 'integer', 'min:0'],
            'unit'                => ['required', 'string', 'max:20'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'is_active'           => ['boolean'],
            'image'               => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
