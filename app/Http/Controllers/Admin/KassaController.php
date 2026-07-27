<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarSale;
use App\Models\ComputerSession;
use App\Models\KassaClosure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/**
 * Kassa — oxirgi yopilgandan (yoki hech qachon yopilmagan bo'lsa, boshidan)
 * hozirgacha bo'lgan BARCHA savdoni (bar + kompyuter vaqt narxi) ko'rsatadi.
 *
 * Faqat superadmin yopa oladi. Admin uchun bu sahifa doim "joriy ochiq davr"
 * sifatida ko'rinadi va yopish tugmasi umuman chiqmaydi.
 *
 * "Yopilgan kassalar tarixi" bo'limi ham FAQAT superadminga ko'rinadi —
 * oddiy admin uchun bu ma'lumot butunlay yuklanmaydi va uzatilmaydi.
 */
class KassaController extends Controller
{
    public function index(Request $request): View
    {
        $periodStart = KassaClosure::currentPeriodStart();
        $now = now();

        [$barSales, $closedSessions, $summary] = $this->periodData($periodStart, $now);

        $isSuperAdmin = (bool) $request->user()?->isSuperAdmin();

        return view('admin.kassa.index', [
            'periodStart' => $periodStart,
            'periodEnd' => $now,
            'barSales' => $barSales,
            'closedSessions' => $closedSessions,
            'summary' => $summary,

            // Oddiy admin uchun tarix umuman so'ralmaydi (query yo'q, bo'sh
            // to'plam). Faqat superadmin uchun to'liq breakdown bilan
            // birga tayyorlanadi va sahifa yuklanganda darhol uzatiladi.
            'history' => $isSuperAdmin ? $this->historyWithBreakdown() : collect(),
        ]);
    }

    public function close(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403, 'Faqat super admin kassani yopa oladi.');

        $periodStart = KassaClosure::currentPeriodStart();
        $periodEnd = now();

        [, , $summary] = $this->periodData($periodStart, $periodEnd);

        if ($summary['sessions_count'] === 0 && $summary['bar_sales_count'] === 0) {
            return back()->with('error', 'Yopish uchun hech qanday savdo topilmadi.');
        }

        KassaClosure::create([
            'closed_by_id' => $request->user()->id,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'computers_count' => $summary['computers_count'],
            'sessions_count' => $summary['sessions_count'],
            'computer_time_total' => $summary['computer_time_total'],
            'bar_sales_total' => $summary['bar_total'],
            'bar_sales_profit' => $summary['bar_profit'],
            'total' => $summary['grand_total'],
            'profit' => $summary['grand_profit'],
        ]);

        return redirect()->route('admin.kassa.index')->with('success', 'Kassa yopildi. Yangi davr boshlandi.');
    }

    /**
     * @return array{0: Collection, 1: Collection, 2: array}
     */
    private function periodData(Carbon $start, Carbon $end): array
    {
        $barSales = BarSale::query()
            ->with(['user', 'items'])
            ->where('paid_at', '>', $start)
            ->where('paid_at', '<=', $end)
            ->orderByDesc('paid_at')
            ->get();

        $closedSessions = ComputerSession::query()
            ->with('computer')
            ->whereNotNull('closed_at')
            ->where('closed_at', '>', $start)
            ->where('closed_at', '<=', $end)
            ->orderByDesc('closed_at')
            ->get();

        $barTotal = (float) $barSales->sum('total');
        $barProfit = (float) $barSales->sum('profit');

        // Kompyuter vaqt narxiga tannarx yo'q (elektr/xarajat kuzatilmaydi),
        // shuning uchun to'liq summasi ham foyda hisoblanadi.
        $computerTimeTotal = (float) $closedSessions->sum('computer_charge');

        $summary = [
            'bar_total' => $barTotal,
            'bar_profit' => $barProfit,
            'bar_sales_count' => $barSales->count(),
            'computer_time_total' => $computerTimeTotal,
            'computers_count' => $closedSessions->pluck('computer_id')->unique()->count(),
            'sessions_count' => $closedSessions->count(),
            'grand_total' => $barTotal + $computerTimeTotal,
            'grand_profit' => $barProfit + $computerTimeTotal,
        ];

        return [$barSales, $closedSessions, $summary];
    }

    /**
     * Yopilgan kassalar tarixi — har bir davr uchun mahsulot va kompyuter
     * bo'yicha breakdown allaqachon hisoblab qo'shilgan holda. Faqat
     * superadmin sahifasi uchun chaqiriladi.
     */
    private function historyWithBreakdown(): Collection
    {
        $query = KassaClosure::with('closedBy')->latest('period_end')->limit(20);

        if (Schema::hasColumn('kassa_closures', 'is_initial')) {
            $query->where('is_initial', false);
        }

        return $query->get()->map(function (KassaClosure $closure) {
            $closure->breakdown = $this->periodBreakdown($closure->period_start, $closure->period_end);

            return $closure;
        });
    }

    /**
     * Berilgan davr uchun: qaysi mahsulotdan qancha va qaysi kompyuterdan
     * qancha pul tushganini hisoblab beradi.
     *
     * @return array{products: \Illuminate\Support\Collection, computers: \Illuminate\Support\Collection}
     */
    private function periodBreakdown(Carbon $start, Carbon $end): array
    {
        $products = DB::table('bar_sale_items')
            ->join('bar_sales', 'bar_sale_items.bar_sale_id', '=', 'bar_sales.id')
            ->where('bar_sales.paid_at', '>', $start)
            ->where('bar_sales.paid_at', '<=', $end)
            ->select('bar_sale_items.product_name')
            ->selectRaw('SUM(bar_sale_items.quantity) as total_quantity')
            ->selectRaw('SUM(bar_sale_items.line_total) as total_revenue')
            ->selectRaw('SUM(bar_sale_items.profit) as total_profit')
            ->groupBy('bar_sale_items.product_name')
            ->orderByDesc(DB::raw('SUM(bar_sale_items.line_total)'))
            ->get();

        $computers = ComputerSession::query()
            ->with('computer')
            ->whereNotNull('closed_at')
            ->where('closed_at', '>', $start)
            ->where('closed_at', '<=', $end)
            ->get()
            ->groupBy(fn (ComputerSession $s) => $s->computer?->label ?? 'Noma\'lum')
            ->map(fn (Collection $rows) => [
                'label' => $rows->first()->computer?->label ?? 'Noma\'lum',
                'sessions_count' => $rows->count(),
                'total' => round((float) $rows->sum('computer_charge'), 2),
            ])
            ->sortByDesc('total')
            ->values();

        return [
            'products' => $products,
            'computers' => $computers,
        ];
    }
}
