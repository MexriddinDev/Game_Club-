<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $forecastDays = 30;
        $forecastStart = now()->subDays(29)->startOfDay();
        $forecastEnd = now()->endOfDay();

        $soldLast30ByProduct = DB::table('bar_sale_items')
            ->join('bar_sales', 'bar_sale_items.bar_sale_id', '=', 'bar_sales.id')
            ->whereBetween('bar_sales.paid_at', [$forecastStart, $forecastEnd])
            ->select('bar_sale_items.product_id')
            ->selectRaw('SUM(bar_sale_items.quantity) as sold_quantity')
            ->groupBy('bar_sale_items.product_id')
            ->pluck('sold_quantity', 'product_id');

        $products = Product::query()->latest()->paginate(20);

        $products->getCollection()->transform(function ($product) use ($soldLast30ByProduct, $forecastDays) {
            $soldLast30 = (float) ($soldLast30ByProduct[$product->id] ?? 0);
            $averageDailySold = $soldLast30 > 0 ? $soldLast30 / $forecastDays : 0;

            $product->sold_last_30 = $soldLast30;
            $product->average_daily_sold = $averageDailySold;
            $product->estimated_days_left = $averageDailySold > 0
                ? (int) ceil($product->stock_quantity / $averageDailySold)
                : null;

            return $product;
        });

        $totalStockQuantity = Product::query()->sum('stock_quantity');
        $soldLast30Total = (float) $soldLast30ByProduct->sum();
        $averageDailySoldTotal = $soldLast30Total > 0 ? $soldLast30Total / $forecastDays : 0;
        $stockEstimatedDaysTotal = $averageDailySoldTotal > 0
            ? (int) ceil($totalStockQuantity / $averageDailySoldTotal)
            : null;

        return view('admin.products.index', [
            'products' => $products,
            'totalStockQuantity' => $totalStockQuantity,

            'totalStockSaleAmount' => Product::query()
                ->selectRaw('COALESCE(SUM(stock_quantity * sale_price), 0) as total')
                ->value('total'),

            'totalStockCostAmount' => Product::query()
                ->selectRaw('COALESCE(SUM(stock_quantity * cost_price), 0) as total')
                ->value('total'),

            'totalStockProfitAmount' => Product::query()
                ->selectRaw('COALESCE(SUM(stock_quantity * (sale_price - cost_price)), 0) as total')
                ->value('total'),

            'soldLast30Total' => $soldLast30Total,
            'averageDailySoldTotal' => $averageDailySoldTotal,
            'stockEstimatedDaysTotal' => $stockEstimatedDaysTotal,
        ]);
    }

    public function create(): View
    {
        $this->checkSuperAdmin();

        return view('admin.products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->checkSuperAdmin();

        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        unset($data['image']);

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Mahsulot qo‘shildi.');
    }

    public function edit(Product $product): View
    {
        $this->checkSuperAdmin();

        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->checkSuperAdmin();

        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        unset($data['image']);

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Mahsulot yangilandi.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->checkSuperAdmin();

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return back()->with('success', 'Mahsulot o‘chirildi.');
    }

    private function checkSuperAdmin(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'sku' => ['nullable', 'string', 'max:50'],
                'description' => ['nullable', 'string', 'max:1000'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'cost_price' => ['required', 'numeric', 'min:0'],
                'sale_price' => ['required', 'numeric', 'min:0'],
                'stock_quantity' => ['required', 'integer', 'min:0'],
                'is_active' => ['nullable', 'boolean'],
            ]) + ['is_active' => false];
    }
}
