<?php

namespace App\Http\Controllers;

use App\Models\Desk;
use App\Models\Setting;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, AvailabilityService $availability): View
    {
        $startsAt = $this->parseDate($request->input('starts_at'), now()->minute(0)->second(0));
        $endsAt = $this->parseDate($request->input('ends_at'), (clone $startsAt)->addHour());

        if ($endsAt->lessThanOrEqualTo($startsAt)) {
            $endsAt = (clone $startsAt)->addHour();
        }

        $desks = Desk::query()
            ->with(['computers' => fn ($query) => $query->active()->orderBy('side')->orderBy('position_index')])
            ->orderBy('sort_order')
            ->get();

        return view('home', [
            'desks' => $desks,
            'busyMap' => $availability->busyMap($startsAt, $endsAt),
            'upcomingByComputer' => $availability->upcomingByComputer(),
            'startsAt' => $startsAt,
            'endsAt' => $endsAt,
            'paymentCard' => Setting::getValue('payment_card_number', '9860 0000 0000 0000'),
            'salonPhone' => Setting::getValue('salon_phone', '+998 90 000 00 00'),
            'salonName' => Setting::getValue('salon_name', 'CyberClub'),
        ]);
    }

    private function parseDate(?string $value, Carbon $fallback): Carbon
    {
        try {
            return $value ? Carbon::parse($value) : $fallback;
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
