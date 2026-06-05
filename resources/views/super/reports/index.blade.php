@extends('layouts.app', ['title' => 'Super hisobot'])

@section('content')

    <div class="space-y-6">

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white">
                        Super hisobot
                    </h1>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Savdo, foyda, diagramma, ombor tannarxi va mahsulot yetish taxmini.
                    </p>
                </div>

                <form method="GET" class="flex flex-col gap-3 sm:flex-row">
                    <input
                        type="date"
                        name="start_date"
                        value="{{ $start->format('Y-m-d') }}"
                        class="rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                    <input
                        type="date"
                        name="end_date"
                        value="{{ $end->format('Y-m-d') }}"
                        class="rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                    <button class="rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-black text-white hover:bg-indigo-700">
                        Ko‘rish
                    </button>
                </form>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="text-sm font-bold text-slate-500">Bugungi umumiy savdo</div>
                <div class="mt-2 text-2xl font-black text-slate-900 dark:text-white">
                    {{ number_format($todayTotalRevenue, 0, '.', ' ') }} so‘m
                </div>
            </div>

            <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm dark:border-emerald-900 dark:bg-emerald-950/40">
                <div class="text-sm font-bold text-emerald-700">Bugungi umumiy foyda</div>
                <div class="mt-2 text-2xl font-black text-emerald-700">
                    {{ number_format($todayTotalProfit, 0, '.', ' ') }} so‘m
                </div>
            </div>

            <div class="rounded-3xl border border-blue-200 bg-blue-50 p-5 shadow-sm dark:border-blue-900 dark:bg-blue-950/40">
                <div class="text-sm font-bold text-blue-700">Bugungi computer</div>
                <div class="mt-2 text-2xl font-black text-blue-700">
                    {{ number_format($todayComputer, 0, '.', ' ') }} so‘m
                </div>
            </div>

            <div class="rounded-3xl border border-amber-200 bg-amber-50 p-5 shadow-sm dark:border-amber-900 dark:bg-amber-950/40">
                <div class="text-sm font-bold text-amber-700">Bugungi bar</div>
                <div class="mt-2 text-2xl font-black text-amber-700">
                    {{ number_format($todayBar, 0, '.', ' ') }} so‘m
                </div>
                <div class="mt-1 text-sm font-bold text-emerald-700">
                    Foyda: {{ number_format($todayBarProfit, 0, '.', ' ') }} so‘m
                </div>
            </div>

        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-3xl border border-indigo-200 bg-indigo-50 p-5 shadow-sm dark:border-indigo-900 dark:bg-indigo-950/40">
                <div class="text-sm font-bold text-indigo-700">Shu paytgacha umumiy savdo</div>
                <div class="mt-2 text-2xl font-black text-indigo-700">
                    {{ number_format($allTotalRevenue, 0, '.', ' ') }} so‘m
                </div>
            </div>

            <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm dark:border-emerald-900 dark:bg-emerald-950/40">
                <div class="text-sm font-bold text-emerald-700">Shu paytgacha umumiy foyda</div>
                <div class="mt-2 text-2xl font-black text-emerald-700">
                    {{ number_format($allTotalProfit, 0, '.', ' ') }} so‘m
                </div>
            </div>

            <div class="rounded-3xl border border-blue-200 bg-blue-50 p-5 shadow-sm dark:border-blue-900 dark:bg-blue-950/40">
                <div class="text-sm font-bold text-blue-700">Computer jami foyda</div>
                <div class="mt-2 text-2xl font-black text-blue-700">
                    {{ number_format($allComputerProfit, 0, '.', ' ') }} so‘m
                </div>
            </div>

            <div class="rounded-3xl border border-amber-200 bg-amber-50 p-5 shadow-sm dark:border-amber-900 dark:bg-amber-950/40">
                <div class="text-sm font-bold text-amber-700">Bar jami foyda</div>
                <div class="mt-2 text-2xl font-black text-amber-700">
                    {{ number_format($allBarProfit, 0, '.', ' ') }} so‘m
                </div>
            </div>

        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-6">

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="text-sm font-bold text-slate-500">Mahsulot turi</div>
                <div class="mt-2 text-2xl font-black text-slate-900 dark:text-white">
                    {{ number_format($stockProductsCount, 0, '.', ' ') }}
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="text-sm font-bold text-slate-500">Jami qoldiq</div>
                <div class="mt-2 text-2xl font-black text-slate-900 dark:text-white">
                    {{ number_format($stockQuantityTotal, 0, '.', ' ') }}
                </div>
            </div>

            <div class="rounded-3xl border border-rose-200 bg-rose-50 p-5 shadow-sm dark:border-rose-900 dark:bg-rose-950/40">
                <div class="text-sm font-bold text-rose-700">Umumiy tannarx</div>
                <div class="mt-2 text-2xl font-black text-rose-700">
                    {{ number_format($stockCostAmountTotal, 0, '.', ' ') }} so‘m
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="text-sm font-bold text-slate-500">Sotuv summasi</div>
                <div class="mt-2 text-2xl font-black text-slate-900 dark:text-white">
                    {{ number_format($stockSaleAmountTotal, 0, '.', ' ') }} so‘m
                </div>
            </div>

            <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm dark:border-emerald-900 dark:bg-emerald-950/40">
                <div class="text-sm font-bold text-emerald-700">Ombordagi foyda</div>
                <div class="mt-2 text-2xl font-black text-emerald-700">
                    {{ number_format($stockProfitAmountTotal, 0, '.', ' ') }} so‘m
                </div>
            </div>

            <div class="rounded-3xl border border-indigo-200 bg-indigo-50 p-5 shadow-sm dark:border-indigo-900 dark:bg-indigo-950/40">
                <div class="text-sm font-bold text-indigo-700">Taxminiy yetadi</div>
                <div class="mt-2 text-2xl font-black text-indigo-700">
                    {{ $stockEstimatedDaysTotal ? number_format($stockEstimatedDaysTotal, 0, '.', ' ') . ' kun' : 'Hisoblanmadi' }}
                </div>
            </div>

        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
                <div>
                    <h2 class="text-xl font-black text-slate-900 dark:text-white">
                        Savdo diagrammasi
                    </h2>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Tanlangan sana oralig‘ida computer savdosi, bar savdosi va bar foydasi.
                    </p>
                </div>

                <div class="text-sm font-bold text-slate-500">
                    {{ $start->format('d.m.Y') }} — {{ $end->format('d.m.Y') }}
                </div>
            </div>

            <div class="mt-6 h-[360px]">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-xl font-black text-slate-900 dark:text-white">
                    Bugungi computer savdosi
                </h2>

                <div class="mt-5 overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-700">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-100 text-xs uppercase text-slate-500 dark:bg-slate-800">
                        <tr>
                            <th class="px-4 py-3">PC</th>
                            <th class="px-4 py-3">Mijoz</th>
                            <th class="px-4 py-3">Vaqt</th>
                            <th class="px-4 py-3">Summa</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse($todayComputerSales as $sale)
                            <tr>
                                <td class="px-4 py-3 font-black text-slate-900 dark:text-white">
                                    {{ $sale->computer?->label }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                    {{ $sale->customer_name }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                    {{ $sale->approved_at?->format('H:i') }}
                                </td>
                                <td class="px-4 py-3 font-black text-slate-900 dark:text-white">
                                    {{ number_format($sale->price, 0, '.', ' ') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                                    Bugun computer savdosi yo‘q.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>

                        <tfoot class="bg-slate-100 font-black dark:bg-slate-800">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-slate-900 dark:text-white">
                                JAMI
                            </td>
                            <td class="px-4 py-3 text-slate-900 dark:text-white">
                                {{ number_format($todayComputerSalesTotal, 0, '.', ' ') }} so‘m
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-xl font-black text-slate-900 dark:text-white">
                    Bugungi bar savdosi
                </h2>

                <div class="mt-5 overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-700">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-100 text-xs uppercase text-slate-500 dark:bg-slate-800">
                        <tr>
                            <th class="px-4 py-3">Vaqt</th>
                            <th class="px-4 py-3">To‘lov</th>
                            <th class="px-4 py-3">Summa</th>
                            <th class="px-4 py-3">Foyda</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse($todayBarSales as $sale)
                            <tr>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                    {{ $sale->paid_at?->format('H:i') }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                    {{ $sale->payment_method }}
                                </td>
                                <td class="px-4 py-3 font-black text-slate-900 dark:text-white">
                                    {{ number_format($sale->total, 0, '.', ' ') }}
                                </td>
                                <td class="px-4 py-3 font-black text-emerald-600">
                                    {{ number_format($sale->profit, 0, '.', ' ') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                                    Bugun bar savdosi yo‘q.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>

                        <tfoot class="bg-slate-100 font-black dark:bg-slate-800">
                        <tr>
                            <td colspan="2" class="px-4 py-3 text-slate-900 dark:text-white">
                                JAMI
                            </td>
                            <td class="px-4 py-3 text-slate-900 dark:text-white">
                                {{ number_format($todayBarSalesTotal, 0, '.', ' ') }} so‘m
                            </td>
                            <td class="px-4 py-3 text-emerald-600">
                                {{ number_format($todayBarSalesProfit, 0, '.', ' ') }} so‘m
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-xl font-black text-slate-900 dark:text-white">
                Mahsulot qancha kunga yetadi?
            </h2>

            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Hisob-kitob oxirgi 30 kunlik o‘rtacha sotuvga qarab qilinadi.
            </p>

            <div class="mt-5 overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-700">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase text-slate-500 dark:bg-slate-800">
                    <tr>
                        <th class="px-4 py-3">Mahsulot</th>
                        <th class="px-4 py-3">Qoldiq</th>
                        <th class="px-4 py-3">30 kunda sotildi</th>
                        <th class="px-4 py-3">Kunlik o‘rtacha</th>
                        <th class="px-4 py-3">Taxminan yetadi</th>
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($productForecasts as $product)
                        <tr>
                            <td class="px-4 py-3 font-black text-slate-900 dark:text-white">
                                {{ $product->name }}
                            </td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300">
                                {{ number_format($product->stock_quantity, 0, '.', ' ') }}
                            </td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300">
                                {{ number_format($product->sold_last_30, 0, '.', ' ') }}
                            </td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300">
                                {{ number_format($product->average_daily_sold, 2, '.', ' ') }}
                            </td>
                            <td class="px-4 py-3 font-black text-indigo-700">
                                {{ $product->estimated_days_left ? number_format($product->estimated_days_left, 0, '.', ' ') . ' kun' : 'Sotuv yo‘q' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                Mahsulot topilmadi.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                    <tfoot class="bg-slate-100 font-black dark:bg-slate-800">
                    <tr>
                        <td class="px-4 py-3 text-slate-900 dark:text-white">JAMI</td>
                        <td class="px-4 py-3 text-slate-900 dark:text-white">
                            {{ number_format($stockQuantityTotal, 0, '.', ' ') }}
                        </td>
                        <td class="px-4 py-3 text-slate-900 dark:text-white">
                            {{ number_format($soldLast30Total, 0, '.', ' ') }}
                        </td>
                        <td class="px-4 py-3 text-slate-900 dark:text-white">
                            {{ number_format($averageDailySoldTotal, 2, '.', ' ') }}
                        </td>
                        <td class="px-4 py-3 text-indigo-700">
                            {{ $stockEstimatedDaysTotal ? number_format($stockEstimatedDaysTotal, 0, '.', ' ') . ' kun' : 'Hisoblanmadi' }}
                        </td>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-xl font-black text-slate-900 dark:text-white">
                Eng foydali mahsulotlar
            </h2>

            <div class="mt-5 overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-700">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase text-slate-500 dark:bg-slate-800">
                    <tr>
                        <th class="px-4 py-3">Mahsulot</th>
                        <th class="px-4 py-3">Sotilgan dona</th>
                        <th class="px-4 py-3">Savdo</th>
                        <th class="px-4 py-3">Foyda</th>
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($productStats as $product)
                        <tr>
                            <td class="px-4 py-3 font-black text-slate-900 dark:text-white">
                                {{ $product->product_name }}
                            </td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                {{ number_format($product->total_quantity, 0, '.', ' ') }}
                            </td>
                            <td class="px-4 py-3 font-bold text-slate-900 dark:text-white">
                                {{ number_format($product->total_revenue, 0, '.', ' ') }} so‘m
                            </td>
                            <td class="px-4 py-3 font-black text-emerald-600">
                                {{ number_format($product->total_profit, 0, '.', ' ') }} so‘m
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                                Ma’lumot yo‘q.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                    <tfoot class="bg-slate-100 font-black dark:bg-slate-800">
                    <tr>
                        <td class="px-4 py-3 text-slate-900 dark:text-white">JAMI</td>
                        <td class="px-4 py-3 text-slate-900 dark:text-white">
                            {{ number_format($productStats->sum('total_quantity'), 0, '.', ' ') }}
                        </td>
                        <td class="px-4 py-3 text-slate-900 dark:text-white">
                            {{ number_format($productStats->sum('total_revenue'), 0, '.', ' ') }} so‘m
                        </td>
                        <td class="px-4 py-3 text-emerald-600">
                            {{ number_format($productStats->sum('total_profit'), 0, '.', ' ') }} so‘m
                        </td>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const labels = @json($labels);
        const computerData = @json($computerData);
        const barData = @json($barData);
        const barProfitData = @json($barProfitData);

        const ctx = document.getElementById('salesChart');

        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Computer savdosi',
                            data: computerData,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, .12)',
                            tension: .35,
                            fill: true
                        },
                        {
                            label: 'Bar savdosi',
                            data: barData,
                            borderColor: '#f59e0b',
                            backgroundColor: 'rgba(245, 158, 11, .12)',
                            tension: .35,
                            fill: true
                        },
                        {
                            label: 'Bar foydasi',
                            data: barProfitData,
                            borderColor: '#059669',
                            backgroundColor: 'rgba(5, 150, 105, .12)',
                            tension: .35,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' +
                                        new Intl.NumberFormat('uz-UZ').format(context.parsed.y) +
                                        ' so‘m';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                callback: function(value) {
                                    return new Intl.NumberFormat('uz-UZ').format(value);
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
@endpush
