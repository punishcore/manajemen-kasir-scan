<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_transaksi' => $this->kode_transaksi,
            'user_id' => $this->user_id,
            'total_harga' => $this->total_harga,
            'bayar' => $this->bayar,
            'kembalian' => $this->kembalian,
            'metode_pembayaran' => $this->metode_pembayaran,
        ];
    }
}
