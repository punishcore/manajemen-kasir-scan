<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'transaction_code',
        'user_id',
        'subtotal',
        'discount_total',
        'grand_total',
        'payment_method',
        'paid_amount',
        'change_amount',
        'status',
        'voided_reason',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'subtotal'       => 'decimal:2',
            'discount_total' => 'decimal:2',
            'grand_total'    => 'decimal:2',
            'paid_amount'    => 'decimal:2',
            'change_amount'  => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}
