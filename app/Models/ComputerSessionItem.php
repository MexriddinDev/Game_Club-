<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function session(): BelongsTo
    {
        return $this->belongsTo(ComputerSession::class, 'computer_session_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
