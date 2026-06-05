<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Computer;
use App\Models\Reservation;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        $pendingQuery = Reservation::query()
            ->with('computer.desk')
            ->where('status', Reservation::STATUS_PENDING);

        $approvedQuery = Reservation::query()
            ->with('computer.desk', 'approvedBy')
            ->where('status', Reservation::STATUS_APPROVED)
            ->where('ends_at', '>', now()->subDay());

        return view('admin.reservations.index', [
            'computers' => Computer::query()->with('desk')->active()->orderBy('number')->get(),

            'pendingReservations' => (clone $pendingQuery)
                ->latest()
                ->paginate(15, ['*'], 'pending_page'),

            'approvedReservations' => (clone $approvedQuery)
                ->orderBy('starts_at')
                ->paginate(15, ['*'], 'approved_page'),

            'pendingTotalPrice' => (clone $pendingQuery)->sum('price'),
            'approvedTotalPrice' => (clone $approvedQuery)->sum('price'),
        ]);
    }

    public function store(Request $request, AvailabilityService $availability): RedirectResponse
    {
        $data = $request->validate([
            'computer_id' => ['required', 'exists:computers,id'],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'payment_method' => ['required', 'in:cash,card,click,payme,card_transfer'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $computer = Computer::query()->active()->findOrFail($data['computer_id']);
        $startsAt = Carbon::parse($data['starts_at']);
        $endsAt = Carbon::parse($data['ends_at']);

        if ($availability->hasConflict($computer->id, $startsAt, $endsAt)) {
            return back()->withInput()->with('error', 'Bu kompyuter tanlangan vaqtda band.');
        }

        Reservation::create([
            'computer_id' => $computer->id,
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'status' => Reservation::STATUS_APPROVED,
            'price' => $availability->calculatePrice($computer, $startsAt, $endsAt),
            'payment_method' => $data['payment_method'],
            'admin_note' => $data['admin_note'] ?? null,
            'created_by_id' => $request->user()->id,
            'approved_by_id' => $request->user()->id,
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Band qilish yaratildi.');
    }

    public function approve(Request $request, Reservation $reservation, AvailabilityService $availability): RedirectResponse
    {
        if ($reservation->status !== Reservation::STATUS_PENDING) {
            return back()->with('error', 'Faqat kutilayotgan so‘rovni tasdiqlash mumkin.');
        }

        if ($availability->hasConflict($reservation->computer_id, $reservation->starts_at, $reservation->ends_at, $reservation->id)) {
            return back()->with('error', 'Bu vaqt oralig‘ida kompyuter allaqachon band qilingan.');
        }

        $reservation->update([
            'status' => Reservation::STATUS_APPROVED,
            'approved_by_id' => $request->user()->id,
            'approved_at' => now(),
            'admin_note' => $request->input('admin_note'),
        ]);

        return back()->with('success', 'So‘rov tasdiqlandi va kompyuter band qilindi.');
    }

    public function complete(Reservation $reservation): RedirectResponse
    {
        if ($reservation->status !== Reservation::STATUS_APPROVED) {
            return back()->with('error', 'Faqat tasdiqlangan bandlikni tugatish mumkin.');
        }

        $reservation->update([
            'status' => Reservation::STATUS_COMPLETED,
        ]);

        return back()->with('success', 'Bandlik tugatildi.');
    }

    public function cancel(Request $request, Reservation $reservation): RedirectResponse
    {
        if (! in_array($reservation->status, [Reservation::STATUS_PENDING, Reservation::STATUS_APPROVED], true)) {
            return back()->with('error', 'Bu bandlikni bekor qilib bo‘lmaydi.');
        }

        $reservation->update([
            'status' => Reservation::STATUS_CANCELED,
            'canceled_by_id' => $request->user()->id,
            'canceled_at' => now(),
            'admin_note' => trim(($reservation->admin_note ? $reservation->admin_note.PHP_EOL : '').'Bekor qilindi: '.$request->input('reason')),
        ]);

        return back()->with('success', 'Bandlik bekor qilindi.');
    }
}
