<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarSale;
use App\Models\Desk;
use App\Models\Reservation;
use App\Services\AvailabilityService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(AvailabilityService $availability): View
    {
        $today = now()->toDateString();

        $desks = Desk::query()
            ->with(['computers' => fn ($query) => $query->active()->orderBy('side')->orderBy('position_index')])
            ->orderBy('sort_order')
            ->get();

        $pendingReservations = Reservation::query()
            ->with('computer.desk')
            ->where('status', Reservation::STATUS_PENDING)
            ->latest()
            ->limit(8)
            ->get();

        $activeReservations = Reservation::query()
            ->with('computer.desk')
            ->where('status', Reservation::STATUS_APPROVED)
            ->where('ends_at', '>', now())
            ->orderBy('starts_at')
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'desks' => $desks,
            'busyMap' => $availability->busyMap(now(), now()->addHour()),
            'upcomingByComputer' => $availability->upcomingByComputer(),
            'pendingReservations' => $pendingReservations,
            'activeReservations' => $activeReservations,
            'todayComputerRevenue' => Reservation::query()
                ->whereIn('status', [Reservation::STATUS_APPROVED, Reservation::STATUS_COMPLETED])
                ->whereDate('approved_at', $today)
                ->sum('price'),
            'todayBarRevenue' => BarSale::query()
                ->whereDate('paid_at', $today)
                ->sum('total'),
            'pendingCount' => Reservation::query()->where('status', Reservation::STATUS_PENDING)->count(),
        ]);
    }
}
