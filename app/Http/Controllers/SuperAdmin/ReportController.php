<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\BarSale;
use App\Models\BarSaleItem;
use App\Models\ComputerSession;
use App\Models\Product;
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

        // Faqat yopilgan (yakunlangan) kompyuter sessiyalari hisobga olinadi
        $computerQuery = ComputerSession::query()->whereNotNull('closed_at');

        $todayComputer = (clone $computerQuery)->whereDate('closed_at', $today)->sum('computer_charge');
        $yesterdayComputer = (clone $computerQuery)->whereDate('closed_at', $yesterday)->sum('computer_charge');
        $allComputer = (clone $computerQuery)->sum('computer_charge');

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

        // Period computer sessions
        $computerSessions = (clone $computerQuery)
            ->whereBetween('closed_at', [$start, $end])
            ->with('computer.desk', 'user')
            ->orderBy('closed_at')
            ->get(['id', 'computer_id', 'user_id', 'opened_at', 'closed_at', 'product_total', 'computer_charge', 'total', 'profit']);

        $barSales = BarSale::query()
            ->whereBetween('paid_at', [$start, $end])
            ->with('items', 'user')
            ->orderBy('paid_at')
            ->get(['id', 'total', 'profit', 'payment_method', 'paid_at', 'user_id']);

        $computerByDate = $computerSessions
            ->groupBy(fn ($row) => $row->closed_at->toDateString())
            ->map(fn ($rows) => round((float) $rows->sum('computer_charge'), 2));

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

        $todayComputerSales = ComputerSession::query()
            ->with('computer.desk', 'user')
            ->whereNotNull('closed_at')
            ->whereDate('closed_at', $today)
            ->latest('closed_at')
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
        $periodComputerByLabel = $computerSessions
            ->groupBy(fn ($cs) => $cs->computer?->label ?? 'Noma\'lum')
            ->map(fn ($rows) => [
                'label' => $rows->first()->computer?->label ?? 'Noma\'lum',
                'count' => $rows->count(),
                'total' => round((float) $rows->sum('computer_charge'), 2),
            ])
            ->sortByDesc('total')
            ->values();

        // Blade eski Reservation property nomlariga tayangani uchun
        // ComputerSession collection'ini moslashtiramiz (id, computer_id,
        // customer_name, price, payment_method, approved_at, computer).
        $periodReservations = $computerSessions->map(function (ComputerSession $session) {
            return (object) [
                'id' => $session->id,
                'computer_id' => $session->computer_id,
                'customer_name' => $session->user?->name,
                'price' => $session->computer_charge,
                'payment_method' => null,
                'approved_at' => $session->closed_at,
                'computer' => $session->computer,
            ];
        });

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
            'todayComputerSalesTotal'=> $todayComputerSales->sum('computer_charge'),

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
            'periodReservations'     => $periodReservations,
            'periodBarSales'         => $barSales,
            'periodBarItems'         => $periodBarItems,
            'periodComputerByLabel'  => $periodComputerByLabel,
        ]);
    }
}
