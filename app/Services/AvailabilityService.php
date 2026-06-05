<?php

namespace App\Services;

use App\Models\Computer;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AvailabilityService
{
    public function hasConflict(int $computerId, Carbon $startsAt, Carbon $endsAt, ?int $ignoreReservationId = null): bool
    {
        return Reservation::query()
            ->where('computer_id', $computerId)
            ->where('status', Reservation::STATUS_APPROVED)
            ->when($ignoreReservationId, fn ($query) => $query->where('id', '!=', $ignoreReservationId))
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();
    }

    public function busyMap(Carbon $startsAt, Carbon $endsAt): array
    {
        return Reservation::query()
            ->with('computer')
            ->where('status', Reservation::STATUS_APPROVED)
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->orderBy('starts_at')
            ->get()
            ->keyBy('computer_id')
            ->all();
    }

    public function upcomingByComputer(): Collection
    {
        return Reservation::query()
            ->where('status', Reservation::STATUS_APPROVED)
            ->where('ends_at', '>', now())
            ->orderBy('starts_at')
            ->get()
            ->groupBy('computer_id');
    }

    public function calculatePrice(Computer $computer, Carbon $startsAt, Carbon $endsAt): float
    {
        $minutes = max(0, $startsAt->diffInMinutes($endsAt));
        $hours = $minutes / 60;

        return round(((float) $computer->hourly_rate) * $hours, 2);
    }
}
