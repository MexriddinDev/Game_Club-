<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $computer_session_id
 * @property int|null $product_id
 * @property string $product_name
 * @property int $quantity
 * @property float $unit_cost
 * @property float $unit_price
 * @property float $line_total
 * @property float $profit
 */
class ComputerSessionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'computer_session_id',
        'product_id',
        'product_name',
        'quantity',
        'unit_cost',
        'unit_price',
        'line_total',
        'profit',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_cost' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
        'profit' => 'decimal:2',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(ComputerSession::class, 'computer_session_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
