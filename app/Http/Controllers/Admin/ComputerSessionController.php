<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarSale;
use App\Models\Computer;
use App\Models\ComputerSession;
use App\Models\Product;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * The database is the single source of truth for every computer's status.
 *
 * On every request we rebuild:
 *   - status            ('open' | 'busy' | 'closed')
 *   - opened_at         (timestamp of the currently open session, if any)
 *   - total              (running total of the currently open session)
 *   - current_session_id (id of the currently open session, if any)
 *   - reservation_status ('active' | 'upcoming' | null)
 *
 * The frontend never keeps its own copy of this state (no "openIds"/"busyIds"
 * arrays). Every time the modal closes, the page is reloaded so the grid is
 * re-rendered straight from the database — this is what permanently fixes the
 * "green becomes red after refresh" bug: there was never a second source of
 * truth to drift out of sync in the first place.
 */
class ComputerSessionController extends Controller
{
    public function index(): View
    {
        $computers = Computer::query()
            ->with('desk')
            ->active()
            ->orderBy('number')
            ->get();

        $computerIds = $computers->pluck('id');

        $openSessions = $this->openSessionsFor($computerIds);
        $reservations = $this->relevantReservationsFor($computerIds);

        $computers = $computers->map(fn (Computer $computer) => $this->decorateComputer(
            $computer,
            $openSessions->get($computer->id),
            $reservations->get($computer->id),
        ));

        return view('admin.computers.index', [
            'computers' => $computers,
            'recentClosed' => $this->recentClosedSessions(),
        ]);
    }

    public function show(Computer $computer): View
    {
        $session = ComputerSession::query()
            ->where('computer_id', $computer->id)
            ->whereNull('closed_at')
            ->with('items.product')
            ->first();

        $products = Product::query()
            ->active()
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('admin.computers.show', [
            'computer' => $computer,
            'session' => $session,
            'products' => $products,
        ]);
    }

    public function open(Computer $computer, Request $request): JsonResponse|RedirectResponse
    {
        if ($this->openSessionFor($computer)) {
            return $this->respondError($request, 'Bu kompyuter allaqachon ochilgan.');
        }

        $session = ComputerSession::create([
            'computer_id' => $computer->id,
            'user_id' => $request->user()?->id,
            'opened_at' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Kompyuter ochildi.',
                'opened_at' => $session->opened_at?->toIso8601String(),
                'session_id' => $session->id,
            ]);
        }

        return redirect()->route('admin.computers.index')->with('success', 'Kompyuter ochildi.');
    }

    public function sell(Computer $computer, Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $quantities = collect($data['quantities'])
            ->map(fn ($q) => (int) $q)
            ->filter(fn ($q) => $q > 0);

        if ($quantities->isEmpty()) {
            return $this->respondError($request, 'Kamida bitta mahsulot miqdorini kiriting.');
        }

        $session = $this->openSessionFor($computer);
        if (! $session) {
            return $this->respondError($request, 'Bu kompyuter ochilmagan. Avval oching.');
        }

        try {
            DB::transaction(fn () => $this->sellProductsForSession($session, $computer, $quantities, $request));
        } catch (\RuntimeException $exception) {
            return $this->respondError($request, $exception->getMessage());
        }

        if ($request->wantsJson()) {
            $session->load('items.product');

            return response()->json([
                'message' => 'Mahsulot(lar) qo`shildi.',
                'total' => (float) $session->total,
                'items' => $this->mapSessionItems($session->items),
            ]);
        }

        return back()->with('success', 'Mahsulot(lar) qo`shildi.');
    }

    public function close(Computer $computer, Request $request): JsonResponse|RedirectResponse
    {
        $session = ComputerSession::query()
            ->where('computer_id', $computer->id)
            ->whereNull('closed_at')
            ->with('items.product')
            ->first();

        if (! $session) {
            return $this->respondError($request, 'Kompyuter ochiq emas.');
        }

        $session->update([
            'closed_at' => now(),
            'total' => $session->items->sum('line_total'),
            'profit' => $session->items->sum('profit'),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Kompyuter yopildi va sotuvlar saqlandi.',
                'summary' => [
                    'opened_at' => $session->opened_at?->toDateTimeString(),
                    'closed_at' => $session->closed_at?->toDateTimeString(),
                    'duration_seconds' => $session->closed_at->diffInSeconds($session->opened_at),
                    'total' => (float) $session->total,
                    'profit' => (float) $session->profit,
                    'items' => $this->mapSessionItems($session->items),
                ],
            ]);
        }

        return redirect()->route('admin.computers.index')->with('success', 'Kompyuter yopildi va sotuvlar saqlandi.');
    }

    public function products(): JsonResponse
    {
        $products = Product::query()
            ->active()
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'stock_quantity', 'sale_price', 'image_path']);

        return response()->json($products->map(fn (Product $product) => [
            'id' => $product->id,
            'name' => $product->name,
            'stock_quantity' => $product->stock_quantity,
            'sale_price' => (float) $product->sale_price,
            'image_url' => $this->imageUrl($product->image_path),
        ]));
    }

    public function session(Computer $computer): JsonResponse
    {
        $session = ComputerSession::query()
            ->where('computer_id', $computer->id)
            ->whereNull('closed_at')
            ->with('items.product')
            ->first();

        if (! $session) {
            return response()->json(['items' => [], 'total' => 0, 'opened_at' => null]);
        }

        return response()->json([
            'items' => $this->mapSessionItems($session->items),
            'total' => (float) $session->total,
            'opened_at' => $session->opened_at?->toIso8601String(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Private helpers
    |--------------------------------------------------------------------------
    */

    /**
     * All currently open sessions for the given computers, keyed by computer_id.
     * A single query, no N+1 regardless of how many computers exist.
     *
     * @param  Collection<int, int>  $computerIds
     * @return Collection<int, ComputerSession>
     */
    private function openSessionsFor(Collection $computerIds): Collection
    {
        return ComputerSession::query()
            ->whereIn('computer_id', $computerIds)
            ->whereNull('closed_at')
            ->get()
            ->keyBy('computer_id');
    }

    private function openSessionFor(Computer $computer): ?ComputerSession
    {
        return ComputerSession::query()
            ->where('computer_id', $computer->id)
            ->whereNull('closed_at')
            ->first();
    }

    /**
     * The soonest still-relevant reservation (active now, or upcoming) per
     * computer. A single query regardless of how many computers exist.
     *
     * @param  Collection<int, int>  $computerIds
     * @return Collection<int, Reservation>
     */
    private function relevantReservationsFor(Collection $computerIds): Collection
    {
        $now = now();

        return Reservation::query()
            ->whereIn('computer_id', $computerIds)
            ->where('status', Reservation::STATUS_APPROVED)
            ->where('ends_at', '>=', $now)
            ->orderBy('starts_at')
            ->get()
            ->groupBy('computer_id')
            ->map(fn (Collection $reservations) => $reservations->first());
    }

    /**
     * Attach the fully-computed, database-derived state onto the computer
     * instance. These are plain runtime attributes (never persisted) — the
     * view only ever reads them, it never recomputes or caches them.
     */
    private function decorateComputer(Computer $computer, ?ComputerSession $openSession, ?Reservation $reservation): Computer
    {
        $now = now();
        $isOpen = $openSession !== null;
        $isBusy = ! $isOpen
            && $reservation
            && $reservation->starts_at <= $now
            && $reservation->ends_at >= $now;

        $computer->status = match (true) {
            $isOpen => 'open',
            $isBusy => 'busy',
            default => 'closed',
        };

        $computer->opened_at = $openSession?->opened_at;
        $computer->total = (float) ($openSession?->total ?? 0);
        $computer->current_session_id = $openSession?->id;

        $computer->reservation_status = match (true) {
            $isBusy => 'active',
            $reservation !== null => 'upcoming',
            default => null,
        };
        $computer->reservation_starts_at = $reservation?->starts_at;
        $computer->reservation_ends_at = $reservation?->ends_at;

        return $computer;
    }

    /** Today's closed sessions, with everything the sidebar needs eager loaded. */
    private function recentClosedSessions(): Collection
    {
        return ComputerSession::query()
            ->with(['computer', 'items'])
            ->whereNotNull('closed_at')
            ->whereDate('closed_at', now()->toDateString())
            ->orderByDesc('closed_at')
            ->get();
    }

    /**
     * Sell the requested products against the session, decrementing stock and
     * mirroring the sale into BarSale/BarSaleItem for unified reporting.
     *
     * @param  Collection<int, int>  $quantities  product_id => quantity
     */
    private function sellProductsForSession(ComputerSession $session, Computer $computer, Collection $quantities, Request $request): void
    {
        $products = Product::query()
            ->whereIn('id', $quantities->keys())
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $lineTotalSum = 0;
        $profitSum = 0;
        $saleItemsPayload = [];

        foreach ($quantities as $productId => $quantity) {
            $product = $products->get((int) $productId);

            if (! $product || ! $product->is_active) {
                throw new \RuntimeException('Mahsulot topilmadi yoki faol emas.');
            }

            if ($product->stock_quantity <= 0) {
                throw new \RuntimeException($product->name.' tugagan.');
            }

            if ($product->stock_quantity < $quantity) {
                throw new \RuntimeException($product->name.' uchun omborda yetarli miqdor yo\'q.');
            }

            $lineTotal = ((float) $product->sale_price) * $quantity;
            $lineProfit = (((float) $product->sale_price) - ((float) $product->cost_price)) * $quantity;

            $itemPayload = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => $quantity,
                'unit_cost' => $product->cost_price,
                'unit_price' => $product->sale_price,
                'line_total' => $lineTotal,
                'profit' => $lineProfit,
            ];

            $session->items()->create($itemPayload);
            $saleItemsPayload[] = $itemPayload;

            $product->decrement('stock_quantity', $quantity);

            $lineTotalSum += $lineTotal;
            $profitSum += $lineProfit;
        }

        $session->increment('total', $lineTotalSum);
        $session->increment('profit', $profitSum);

        $barSale = BarSale::create([
            'user_id' => $request->user()?->id,
            'total' => $lineTotalSum,
            'profit' => $profitSum,
            'payment_method' => BarSale::PAYMENT_CASH,
            'paid_at' => $session->opened_at?->utc() ?? now()->utc(),
            'note' => 'Computer sale: #'.$computer->number.' '.$computer->label,
        ]);

        foreach ($saleItemsPayload as $item) {
            $barSale->items()->create($item);
        }
    }

    /** Normalize session items into the single shape used by every JSON endpoint. */
    private function mapSessionItems(Collection $items): Collection
    {
        return $items->map(fn ($item) => [
            'id' => $item->id,
            'product_id' => $item->product_id,
            'product_name' => $item->product_name,
            'quantity' => $item->quantity,
            'unit_price' => (float) $item->unit_price,
            'line_total' => (float) $item->line_total,
            'image_url' => $this->imageUrl($item->product?->image_path),
        ]);
    }

    private function imageUrl(?string $path): string
    {
        return $path ? asset('storage/'.$path) : asset('images/placeholder.png');
    }

    private function respondError(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], 400);
        }

        return back()->with('error', $message);
    }
}
