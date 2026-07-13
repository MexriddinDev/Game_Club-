<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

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

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'profit' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * paid_at timezone fix
     */
    public function getPaidAtAttribute($value)
    {
        if (!$value) {
            return null;
        }

        return Carbon::parse($value)
            ->timezone('Asia/Tashkent');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BarSaleItem::class);
    }
}
