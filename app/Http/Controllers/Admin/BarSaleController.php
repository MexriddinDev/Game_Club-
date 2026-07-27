<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarSale;
use App\Models\KassaClosure;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BarSaleController extends Controller
{
    public function index(): View
    {
        // "Bugungi" emas — joriy (hali yopilmagan) kassa davri. Kassa
        // yopilishi bilan yangi davr boshlanadi va bu ro'yxat 0'dan qayta
        // to'planadi. Bu — Kassa, Bar va Super hisobot uchun yagona haqiqat
        // manbai (KassaClosure::currentPeriodStart()).
        $periodStart = KassaClosure::currentPeriodStart();
        $now = now();

        $sales = BarSale::query()
            ->with([
                'user',
                'items.product',
            ])
            ->whereBetween('paid_at', [$periodStart, $now])
            ->latest('paid_at')
            ->limit(20)
            ->get();

        $products = Product::query()
            ->active()
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        $soldOutProducts = Product::query()
            ->active()
            ->where('stock_quantity', '<=', 0)
            ->orderBy('name')
            ->get();

        return view('admin.bar.index', [
            'products' => $products,
            'soldOutProducts' => $soldOutProducts,

            'sales' => $sales,

            'todayBarTotal' => BarSale::query()
                ->whereBetween('paid_at', [$periodStart, $now])
                ->sum('total'),

            'todayBarProfit' => BarSale::query()
                ->whereBetween('paid_at', [$periodStart, $now])
                ->sum('profit'),

            'todayBarSalesCount' => BarSale::query()
                ->whereBetween('paid_at', [$periodStart, $now])
                ->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'payment_method' => ['required', 'in:cash,card,click,payme,transfer'],
            'note' => ['nullable', 'string', 'max:1000'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $quantities = collect($data['quantities'])
            ->map(fn ($quantity) => (int) $quantity)
            ->filter(fn ($quantity) => $quantity > 0);

        if ($quantities->isEmpty()) {
            return back()->with('error', 'Kamida bitta mahsulot miqdorini kiriting.');
        }

        try {
            DB::transaction(function () use ($quantities, $data, $request) {
                $products = Product::query()
                    ->whereIn('id', $quantities->keys())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0;
                $profit = 0;

                foreach ($quantities as $productId => $quantity) {
                    $product = $products->get((int) $productId);

                    if (! $product || ! $product->is_active) {
                        throw new \RuntimeException('Mahsulot topilmadi yoki faol emas.');
                    }

                    if ($product->stock_quantity <= 0) {
                        throw new \RuntimeException($product->name.' tugagan. Sotuvga qo\'shib bo\'lmaydi.');
                    }

                    if ($product->stock_quantity < $quantity) {
                        throw new \RuntimeException($product->name.' uchun omborda yetarli miqdor yo\'q.');
                    }

                    $total += ((float) $product->sale_price) * $quantity;
                    $profit += (((float) $product->sale_price) - ((float) $product->cost_price)) * $quantity;
                }

                $sale = BarSale::create([
                    'user_id' => $request->user()->id,
                    'total' => $total,
                    'profit' => $profit,
                    'payment_method' => $data['payment_method'],
                    'paid_at' => now(),
                    'note' => $data['note'] ?? null,
                ]);

                foreach ($quantities as $productId => $quantity) {
                    $product = $products->get((int) $productId);

                    $lineTotal = ((float) $product->sale_price) * $quantity;
                    $lineProfit = (((float) $product->sale_price) - ((float) $product->cost_price)) * $quantity;

                    $sale->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $quantity,
                        'unit_cost' => $product->cost_price,
                        'unit_price' => $product->sale_price,
                        'line_total' => $lineTotal,
                        'profit' => $lineProfit,
                    ]);

                    $product->decrement('stock_quantity', $quantity);
                }
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Bar savdosi saqlandi.');
    }
}
