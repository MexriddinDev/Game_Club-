<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $bar_sale_id
 * @property int|null $product_id
 * @property string $product_name
 * @property int $quantity
 * @property float $unit_cost
 * @property float $unit_price
 * @property float $line_total
 * @property float $profit
 */
class BarSaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'bar_sale_id',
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

    public function sale(): BelongsTo
    {
        return $this->belongsTo(BarSale::class, 'bar_sale_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
