<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'computer_ids' => ['required', 'array', 'min:1'],
            'computer_ids.*' => ['required', 'integer', 'exists:computers,id'],

            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:50'],

            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],

            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'customer_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $startsAt = Carbon::parse($validated['starts_at']);
        $endsAt = Carbon::parse($validated['ends_at']);

        $computerIds = array_values(array_unique($validated['computer_ids']));

        $busyComputerIds = Reservation::query()
            ->whereIn('computer_id', $computerIds)
            ->whereIn('status', [
                Reservation::STATUS_PENDING,
                Reservation::STATUS_APPROVED,
            ])
            ->where(function ($query) use ($startsAt, $endsAt) {
                $query
                    ->where('starts_at', '<', $endsAt)
                    ->where('ends_at', '>', $startsAt);
            })
            ->pluck('computer_id')
            ->toArray();

        if (! empty($busyComputerIds)) {
            return back()
                ->withInput()
                ->withErrors([
                    'computer_ids' => 'Tanlangan kompyuterlardan ayrimlari shu vaqtda band. Boshqa vaqt yoki boshqa kompyuter tanlang.',
                ]);
        }

        $receiptPath = null;

        if ($request->hasFile('receipt')) {
            $receiptPath = $request
                ->file('receipt')
                ->store('receipts', 'public');
        }

        $minutes = $startsAt->diffInMinutes($endsAt);
        $hours = max(1, $minutes / 60);

        DB::transaction(function () use ($computerIds, $validated, $startsAt, $endsAt, $receiptPath, $hours) {
            foreach ($computerIds as $computerId) {
                $computer = Computer::findOrFail($computerId);

                Reservation::create([
                    'computer_id' => $computer->id,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,

                    'price' => (int) round($computer->hourly_rate * $hours),
                    'payment_method' => 'card_transfer',

                    'receipt_path' => $receiptPath,
                    'customer_note' => $validated['customer_note'] ?? null,
                    'status' => Reservation::STATUS_PENDING,
                ]);
            }
        });

        return back()->with(
            'success',
            'So‘rovingiz yuborildi. Admin tasdiqlagandan keyin kompyuterlar band qilinadi.'
        );
    }
}
