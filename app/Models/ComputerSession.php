<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class ComputerSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'computer_id',
        'user_id',
        'opened_at',
        'closed_at',
        'total',
        'profit',
    ];

    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
            'total' => 'decimal:2',
            'profit' => 'decimal:2',
        ];
    }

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

    public function getOpenedAtAttribute($value)
    {
        if (! $value) {
            return null;
        }

        return Carbon::parse($value)->timezone('Asia/Tashkent');
    }

    public function getClosedAtAttribute($value)
    {
        if (! $value) {
            return null;
        }

        return Carbon::parse($value)->timezone('Asia/Tashkent');
    }
}
