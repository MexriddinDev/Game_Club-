<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarSale;
use App\Models\Computer;
use App\Models\ComputerSession;
use App\Models\ComputerSessionItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComputerSessionController extends Controller
{
    public function index(): View
    {
        $computers = Computer::query()->with(['desk'])->active()->orderBy('number')->get();

        // fetch open sessions to mark status
        $openSessionIds = ComputerSession::query()->whereNull('closed_at')->pluck('computer_id')->toArray();

        // fetch busy computers by approved reservations that overlap now
        $now = now();
        $busyComputerIds = \App\Models\Reservation::query()
            ->where('status', \App\Models\Reservation::STATUS_APPROVED)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now)
            ->pluck('computer_id')
            ->toArray();

        // session totals for open sessions (computer_id => total)
        $sessionTotals = ComputerSession::query()->whereNull('closed_at')->pluck('total', 'computer_id')->toArray();

        // recent closed sessions summary — faqat BUGUNGI kun bo'yicha
        $recentClosed = ComputerSession::with('computer')
            ->whereNotNull('closed_at')
            ->whereDate('closed_at', now()->toDateString())
            ->orderBy('closed_at', 'desc')
            ->get();

        return view('admin.computers.index', [
            'computers' => $computers,
            'openSessionIds' => $openSessionIds,
            'busyComputerIds' => $busyComputerIds,
            'sessionTotals' => $sessionTotals,
            'recentClosed' => $recentClosed,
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

    public function open(Computer $computer, Request $request)
    {
        $existing = ComputerSession::query()->where('computer_id', $computer->id)->whereNull('closed_at')->first();
        if ($existing) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Bu kompyuter allaqachon ochilgan.'], 400);
            }
            return back()->with('error', 'Bu kompyuter allaqachon ochilgan.');
        }

        $session = ComputerSession::create([
            'computer_id' => $computer->id,
            'user_id' => $request->user()?->id,
            'opened_at' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Kompyuter ochildi.',
                'opened_at' => $session->opened_at?->toDateTimeString(),
                'session_id' => $session->id,
            ]);
        }

        return redirect()->route('admin.computers.index')->with('success', 'Kompyuter ochildi.');
    }

    public function sell(Computer $computer, Request $request)
    {
        $data = $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $quantities = collect($data['quantities'])->map(fn ($q) => (int) $q)->filter(fn ($q) => $q > 0);

        if ($quantities->isEmpty()) {
            if ($request->wantsJson()) return response()->json(['message' => 'Kamida bitta mahsulot miqdorini kiriting.'], 400);
            return back()->with('error', 'Kamida bitta mahsulot miqdorini kiriting.');
        }

        $session = ComputerSession::query()->where('computer_id', $computer->id)->whereNull('closed_at')->first();
        if (! $session) {
            if ($request->wantsJson()) return response()->json(['message' => 'Bu kompyuter ochilmagan. Avval oching.'], 400);
            return back()->with('error', 'Bu kompyuter ochilmagan. Avval oching.');
        }

        try {
            DB::transaction(function () use ($quantities, $request, $session, $computer) {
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

                    $session->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $quantity,
                        'unit_cost' => $product->cost_price,
                        'unit_price' => $product->sale_price,
                        'line_total' => $lineTotal,
                        'profit' => $lineProfit,
                    ]);

                    $saleItemsPayload[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $quantity,
                        'unit_cost' => $product->cost_price,
                        'unit_price' => $product->sale_price,
                        'line_total' => $lineTotal,
                        'profit' => $lineProfit,
                    ];

                    $product->decrement('stock_quantity', $quantity);

                    $lineTotalSum += $lineTotal;
                    $profitSum += $lineProfit;
                }

                // update session totals
                $session->increment('total', $lineTotalSum);
                $session->increment('profit', $profitSum);

                // Mirror computer bar sales into BarSale/BarSaleItem for unified reports.
                $barSale = BarSale::create([
                    'user_id' => $request->user()?->id,
                    'total' => $lineTotalSum,
                    'profit' => $profitSum,
                    'payment_method' => BarSale::PAYMENT_CASH,
                    // Attribute sales to session start day (not close day)
                    'paid_at' => $session->opened_at?->utc() ?? now()->utc(),
                    'note' => 'Computer sale: #'.$computer->number.' '.$computer->label,
                ]);

                foreach ($saleItemsPayload as $item) {
                    $barSale->items()->create($item);
                }
            });
        } catch (\RuntimeException $exception) {
            if ($request->wantsJson()) return response()->json(['message' => $exception->getMessage()], 400);
            return back()->with('error', $exception->getMessage());
        }

        if ($request->wantsJson()) {
            // return updated session info
            $session->load('items');
            return response()->json([
                'message' => 'Mahsulot(lar) qo`shildi.',
                'total' => (float) $session->total,
                'items' => $session->items->map(fn($i) => [
                    'product_name' => $i->product_name,
                    'quantity' => $i->quantity,
                    'unit_price' => (float) $i->unit_price,
                    'line_total' => (float) $i->line_total,
                    'image_path' => $i->product?->image_path,
                ]),
            ]);
        }

        return back()->with('success', 'Mahsulot(lar) qo`shildi.');
    }

    public function close(Computer $computer, Request $request)
    {
        $session = ComputerSession::query()->where('computer_id', $computer->id)->whereNull('closed_at')->with('items')->first();

        if (! $session) {
            if ($request->wantsJson()) return response()->json(['message' => 'Kompyuter ochiq emas.'], 400);
            return back()->with('error', 'Kompyuter ochiq emas.');
        }

        // calculate totals from items to be safe
        $total = $session->items->sum('line_total');
        $profit = $session->items->sum('profit');

        $session->update([
            'closed_at' => now(),
            'total' => $total,
            'profit' => $profit,
        ]);

        if ($request->wantsJson()) {
            $durationSeconds = $session->closed_at->diffInSeconds($session->opened_at);
            return response()->json([
                'message' => 'Kompyuter yopildi va sotuvlar saqlandi.',
                'summary' => [
                    'opened_at' => $session->opened_at?->toDateTimeString(),
                    'closed_at' => $session->closed_at?->toDateTimeString(),
                    'duration_seconds' => $durationSeconds,
                    'total' => (float) $session->total,
                    'profit' => (float) $session->profit,
                    'items' => $session->items->map(fn($i) => [
                        'product_name' => $i->product_name,
                        'quantity' => $i->quantity,
                        'unit_price' => (float) $i->unit_price,
                        'line_total' => (float) $i->line_total,
                        'image_path' => $i->product?->image_path,
                    ]),
                ],
            ]);
        }

        return redirect()->route('admin.computers.index')->with('success', 'Kompyuter yopildi va sotuvlar saqlandi.');
    }

    public function products()
    {
        $products = Product::query()
            ->active()
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'stock_quantity', 'sale_price', 'image_path']);

        $mapped = $products->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'stock_quantity' => $p->stock_quantity,
                'sale_price' => (float) $p->sale_price,
                'image_url' => $p->image_path ? asset('storage/' . $p->image_path) : asset('images/placeholder.png'),
            ];
        });

        return response()->json($mapped);
    }

    public function session(Computer $computer)
    {
        $session = ComputerSession::query()
            ->where('computer_id', $computer->id)
            ->whereNull('closed_at')
            ->with('items')
            ->first();

        if (! $session) {
            return response()->json(['items' => [], 'total' => 0, 'opened_at' => null]);
        }

        $items = $session->items->map(function ($item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product_name,
                'quantity' => $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'line_total' => (float) $item->line_total,
                'image_url' => $item->product?->image_path ? asset('storage/' . $item->product->image_path) : asset('images/placeholder.png'),
            ];
        });

        return response()->json([
            'items' => $items,
            'total' => (float) $session->total,
            'opened_at' => $session->opened_at ? $session->opened_at->toDateTimeString() : null,
        ]);
    }
}
