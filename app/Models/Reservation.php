<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELED = 'canceled';

    public const PAYMENT_CARD_TRANSFER = 'card_transfer';
    public const PAYMENT_CASH = 'cash';
    public const PAYMENT_CARD = 'card';
    public const PAYMENT_CLICK = 'click';
    public const PAYMENT_PAYME = 'payme';

    protected $fillable = [
        'computer_id',
        'customer_name',
        'customer_phone',
        'starts_at',
        'ends_at',
        'status',
        'price',
        'payment_method',
        'receipt_path',
        'customer_note',
        'admin_note',
        'created_by_id',
        'approved_by_id',
        'canceled_by_id',
        'approved_at',
        'canceled_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'approved_at' => 'datetime',
            'canceled_at' => 'datetime',
            'price' => 'decimal:2',
        ];
    }

    public function computer(): BelongsTo
    {
        return $this->belongsTo(Computer::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }

    public function canceledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'canceled_by_id');
    }

    public function getDurationMinutesAttribute(): int
    {
        return max(0, $this->starts_at->diffInMinutes($this->ends_at));
    }
}
