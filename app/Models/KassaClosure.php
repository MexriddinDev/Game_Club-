<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class KassaClosure extends Model
{
    protected $fillable = [
        'closed_by_id',
        'period_start',
        'period_end',
        'computers_count',
        'sessions_count',
        'computer_time_total',
        'bar_sales_total',
        'bar_sales_profit',
        'total',
        'profit',

    ];

    protected $casts = [
        'period_start' => 'datetime',
        'period_end' => 'datetime',
        'computer_time_total' => 'decimal:2',
        'bar_sales_total' => 'decimal:2',
        'bar_sales_profit' => 'decimal:2',
        'total' => 'decimal:2',
        'profit' => 'decimal:2',
    ];

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by_id');
    }

    /**
     * Joriy (hali yopilmagan) kassa davrining boshlanish vaqti.
     * Bu — butun tizimning yagona haqiqat manbai: Kassa, Bar sahifa va
     * Super hisobot barchasi shu metoddan foydalanadi, shuning uchun
     * summalar hamma joyda bir xil bo'ladi.
     */
    public static function currentPeriodStart(): Carbon
    {
        $latestEnd = static::max('period_end');

        if ($latestEnd) {
            return Carbon::parse($latestEnd);
        }

        $firstBar = BarSale::min('paid_at');
        $firstSession = ComputerSession::min('closed_at');

        $dates = collect([$firstBar, $firstSession])
            ->filter()
            ->map(fn ($d) => Carbon::parse($d));

        return $dates->isNotEmpty()
            ? $dates->min()
            : now();
    }
}
