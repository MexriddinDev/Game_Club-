<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $desk_id
 * @property string $label
 * @property int $number
 * @property string $side
 * @property int $position_index
 * @property float $hourly_rate
 * @property bool $is_active
 *
 * Runtime-only attributes set by ComputerSessionController::decorateComputer()
 * (never persisted, never in $fillable/$casts):
 * @property string|null $status
 * @property \Illuminate\Support\Carbon|null $opened_at
 * @property float|null $product_total
 * @property float|null $live_time_charge
 * @property float|null $total
 * @property int|null $current_session_id
 * @property string|null $reservation_status
 * @property \Illuminate\Support\Carbon|null $reservation_starts_at
 * @property \Illuminate\Support\Carbon|null $reservation_ends_at
 */
class Computer extends Model
{
    use HasFactory;

    protected $fillable = [
        'desk_id',
        'label',
        'number',
        'side',
        'position_index',
        'hourly_rate',
        'is_active',
    ];

    protected $casts = [
        'hourly_rate' => 'decimal:2',
        'is_active' => 'boolean',
        'position_index' => 'integer',
        'number' => 'integer',
    ];

    public function desk(): BelongsTo
    {
        return $this->belongsTo(Desk::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ComputerSession::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
