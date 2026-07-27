<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int|null $user_id
 * @property float $total
 * @property float $profit
 * @property string $payment_method
 * @property \Illuminate\Support\Carbon $paid_at
 * @property string|null $note
 */
class BarSale extends Model
{
    use HasFactory;

    public const PAYMENT_CASH = 'cash';
    public const PAYMENT_CARD = 'card';
    public const PAYMENT_CLICK = 'click';
    public const PAYMENT_PAYME = 'payme';
    public const PAYMENT_TRANSFER = 'transfer';

    protected $fillable = [
        'user_id',
        'total',
        'profit',
        'payment_method',
        'paid_at',
        'note',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'profit' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BarSaleItem::class);
    }
}
