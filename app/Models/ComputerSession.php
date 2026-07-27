<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $computer_id
 * @property int|null $user_id
 * @property \Illuminate\Support\Carbon $opened_at
 * @property \Illuminate\Support\Carbon|null $closed_at
 * @property float $product_total   Faqat mahsulot savdosi summasi
 * @property float $computer_charge Kompyuter ochiq turgan vaqt uchun ijara narxi (faqat close()da hisoblanadi va yoziladi)
 * @property float $total           product_total + computer_charge
 * @property float $profit
 */
class ComputerSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'computer_id',
        'user_id',
        'opened_at',
        'closed_at',
        'product_total',
        'computer_charge',
        'total',
        'profit',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'product_total' => 'decimal:2',
        'computer_charge' => 'decimal:2',
        'total' => 'decimal:2',
        'profit' => 'decimal:2',
    ];

    public function computer(): BelongsTo
    {
        return $this->belongsTo(Computer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ComputerSessionItem::class);
    }

    public function isOpen(): bool
    {
        return $this->closed_at === null;
    }
}
