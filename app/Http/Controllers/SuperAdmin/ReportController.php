<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\BarSale;
use App\Models\BarSaleItem;
use App\Models\Product;
use App\Models\Reservation;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $start = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : now()->startOfYear()->startOfDay();

        $end = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : now()->endOfDay();

        if ($end->lessThan($start)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $computerQuery = Reservation::query()
            ->whereIn('status', [Reservation::STATUS_APPROVED, Reservation::STATUS_COMPLETED])
            ->whereNotNull('approved_at');

        $todayComputer = (clone $computerQuery)->whereDate('approved_at', $today)->sum('price');
        $yesterdayComputer = (clone $computerQuery)->whereDate('approved_at', $yesterday)->sum('price');
        $allComputer = (clone $computerQuery)->sum('price');

        $todayBar = BarSale::query()->whereDate('paid_at', $today)->sum('total');
        $todayBarProfit = BarSale::query()->whereDate('paid_at', $today)->sum('profit');

        $yesterdayBar = BarSale::query()->whereDate('paid_at', $yesterday)->sum('total');
        $yesterdayBarProfit = BarSale::query()->whereDate('paid_at', $yesterday)->sum('profit');

        $allBar = BarSale::query()->sum('total');
        $allBarProfit = BarSale::query()->sum('profit');

        $allComputerProfit = $allComputer;
        $todayComputerProfit = $todayComputer;
        $yesterdayComputerProfit = $yesterdayComputer;

        $allTotalRevenue = $allComputer + $allBar;
        $allTotalProfit = $allComputerProfit + $allBarProfit;

        // Period reservations ? approved_by ustuni yo'q, olib tashlandi
        $reservations = (clone $computerQuery)
            ->whereBetween('approved_at', [$start, $end])
            ->with('computer.desk')
            ->orderBy('approved_at')
            ->get(['id', 'computer_id', 'customer_name', 'price', 'payment_method', 'approved_at']);

        $barSales = BarSale::query()
            ->whereBetween('paid_at', [$start, $end])
            ->with('items', 'user')
            ->orderBy('paid_at')
            ->get(['id', 'total', 'profit', 'payment_method', 'paid_at', 'user_id']);

        $computerByDate = $reservations
            ->groupBy(fn ($row) => $row->approved_at->toDateString())
            ->map(fn ($rows) => round((float) $rows->sum('price'), 2));

        $barByDate = $barSales
            ->groupBy(fn ($row) => $row->paid_at->toDateString())
            ->map(fn ($rows) => round((float) $rows->sum('total'), 2));

        $barProfitByDate = $barSales
            ->groupBy(fn ($row) => $row->paid_at->toDateString())
            ->map(fn ($rows) => round((float) $rows->sum('profit'), 2));

        $labels = [];
        $computerData = [];
        $barData = [];
        $barProfitData = [];

        foreach (CarbonPeriod::create($start->toDateString(), $end->toDateString()) as $date) {
            $key = $date->toDateString();

            $labels[] = $key;
            $computerData[] = $computerByDate->get($key, 0);
            $barData[] = $barByDate->get($key, 0);
            $barProfitData[] = $barProfitByDate->get($key, 0);
        }

        $productStats = BarSaleItem::query()
            ->select('product_name')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->selectRaw('SUM(line_total) as total_revenue')
            ->selectRaw('SUM(profit) as total_profit')
            ->groupBy('product_name')
            ->orderByDesc(DB::raw('SUM(profit)'))
            ->limit(10)
            ->get();

        $todayBarSales = BarSale::query()
            ->with('items', 'user')
            ->whereDate('paid_at', $today)
            ->latest()
            ->get();

        $todayComputerSales = Reservation::query()
            ->with('computer.desk')
            ->whereIn('status', [Reservation::STATUS_APPROVED, Reservation::STATUS_COMPLETED])
            ->whereDate('approved_at', $today)
            ->latest('approved_at')
            ->get();

        $forecastDays = 30;

        $soldLast30ByProduct = DB::table('bar_sale_items')
            ->join('bar_sales', 'bar_sale_items.bar_sale_id', '=', 'bar_sales.id')
            ->whereBetween('bar_sales.paid_at', [now()->subDays(29)->startOfDay(), now()->endOfDay()])
            ->select('bar_sale_items.product_id')
            ->selectRaw('SUM(bar_sale_items.quantity) as sold_quantity')
            ->groupBy('bar_sale_items.product_id')
            ->pluck('sold_quantity', 'product_id');

        $productForecasts = Product::query()
            ->orderBy('name')
            ->get()
            ->map(function ($product) use ($soldLast30ByProduct, $forecastDays) {
                $soldLast30 = (float) ($soldLast30ByProduct[$product->id] ?? 0);
                $averageDailySold = $soldLast30 > 0 ? $soldLast30 / $forecastDays : 0;

                return (object) [
                    'name' => $product->name,
                    'stock_quantity' => $product->stock_quantity,
                    'sold_last_30' => $soldLast30,
                    'average_daily_sold' => $averageDailySold,
                    'estimated_days_left' => $averageDailySold > 0
                        ? (int) ceil($product->stock_quantity / $averageDailySold)
                        : null,
                ];
            });

        $stockQuantityTotal = Product::query()->sum('stock_quantity');
        $soldLast30Total = (float) $soldLast30ByProduct->sum();
        $averageDailySoldTotal = $soldLast30Total > 0 ? $soldLast30Total / $forecastDays : 0;
        $stockEstimatedDaysTotal = $averageDailySoldTotal > 0
            ? (int) ceil($stockQuantityTotal / $averageDailySoldTotal)
            : null;

        // Period bar items ? tanlangan oraliq uchun mahsulotlar bo'yicha breakdown
        $periodBarItems = BarSaleItem::query()
            ->join('bar_sales', 'bar_sale_items.bar_sale_id', '=', 'bar_sales.id')
            ->whereBetween('bar_sales.paid_at', [$start, $end])
            ->select('bar_sale_items.product_name')
            ->selectRaw('SUM(bar_sale_items.quantity) as total_quantity')
            ->selectRaw('SUM(bar_sale_items.line_total) as total_revenue')
            ->selectRaw('SUM(bar_sale_items.profit) as total_profit')
            ->groupBy('bar_sale_items.product_name')
            ->orderByDesc(DB::raw('SUM(bar_sale_items.line_total)'))
            ->get();

        // Period computer breakdown ? kompyuter bo'yicha guruhlab
        $periodComputerByLabel = $reservations
            ->groupBy(fn ($r) => $r->computer?->label ?? 'Noma\'lum')
            ->map(fn ($rows) => [
                'label'    => $rows->first()->computer?->label ?? 'Noma\'lum',
                'count'    => $rows->count(),
                'total'    => round((float) $rows->sum('price'), 2),
            ])
            ->sortByDesc('total')
            ->values();

        return view('super.reports.index', [
            'start' => $start,
            'end'   => $end,

            'todayComputer'          => $todayComputer,
            'todayComputerProfit'    => $todayComputerProfit,
            'yesterdayComputer'      => $yesterdayComputer,
            'yesterdayComputerProfit'=> $yesterdayComputerProfit,
            'allComputer'            => $allComputer,
            'allComputerProfit'      => $allComputerProfit,

            'todayBar'               => $todayBar,
            'todayBarProfit'         => $todayBarProfit,
            'yesterdayBar'           => $yesterdayBar,
            'yesterdayBarProfit'     => $yesterdayBarProfit,
            'allBar'                 => $allBar,
            'allBarProfit'           => $allBarProfit,

            'todayTotalRevenue'      => $todayComputer + $todayBar,
            'todayTotalProfit'       => $todayComputerProfit + $todayBarProfit,
            'allTotalRevenue'        => $allTotalRevenue,
            'allTotalProfit'         => $allTotalProfit,

            'periodComputer'         => array_sum($computerData),
            'periodBar'              => array_sum($barData),
            'periodBarProfit'        => array_sum($barProfitData),
            'periodTotalRevenue'     => array_sum($computerData) + array_sum($barData),
            'periodTotalProfit'      => array_sum($computerData) + array_sum($barProfitData),

            'labels'                 => $labels,
            'computerData'           => $computerData,
            'barData'                => $barData,
            'barProfitData'          => $barProfitData,

            'productStats'           => $productStats,
            'topProduct'             => $productStats->first(),

            'todayBarSales'          => $todayBarSales,
            'todayComputerSales'     => $todayComputerSales,

            'todayBarSalesTotal'     => $todayBarSales->sum('total'),
            'todayBarSalesProfit'    => $todayBarSales->sum('profit'),
            'todayComputerSalesTotal'=> $todayComputerSales->sum('price'),

            'stockProductsCount'     => Product::query()->where('stock_quantity', '>', 0)->count(),
            'stockQuantityTotal'     => $stockQuantityTotal,

            'stockSaleAmountTotal'   => Product::query()
                ->selectRaw('COALESCE(SUM(stock_quantity * sale_price), 0) as total')
                ->value('total'),

            'stockCostAmountTotal'   => Product::query()
                ->selectRaw('COALESCE(SUM(stock_quantity * cost_price), 0) as total')
                ->value('total'),

            'stockProfitAmountTotal' => Product::query()
                ->selectRaw('COALESCE(SUM(stock_quantity * (sale_price - cost_price)), 0) as total')
                ->value('total'),

            'soldLast30Total'        => $soldLast30Total,
            'averageDailySoldTotal'  => $averageDailySoldTotal,
            'stockEstimatedDaysTotal'=> $stockEstimatedDaysTotal,
            'productForecasts'       => $productForecasts,

            // Period detail
            'periodReservations'     => $reservations,
            'periodBarSales'         => $barSales,
            'periodBarItems'         => $periodBarItems,
            'periodComputerByLabel'  => $periodComputerByLabel,
        ]);
    }
}
