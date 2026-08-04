<?php

namespace App\Modules\Inventory\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'type'       => ['required', 'in:in,adjustment'],
            'quantity'   => ['required', 'integer', 'not_in:0'],
            'note'       => ['required_if:type,adjustment', 'nullable', 'string', 'max:255'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'quantity.not_in'     => 'Jumlah tidak boleh nol.',
            'note.required_if'    => 'Alasan wajib diisi untuk penyesuaian stok.',
        ];
    }
}
