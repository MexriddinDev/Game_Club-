@extends('layouts.app', ['title' => 'Kassa'])

@section('content')

    <div class="space-y-6">

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white">Kassa</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        {{ $periodStart->timestamp === 0 ? 'Boshidan' : $periodStart->format('d.m.Y H:i') }}
                        &mdash; hozirgacha ({{ $periodEnd->format('d.m.Y H:i') }}) bo'lgan barcha savdo.
                        Kassa yopilmaguncha bu ro'yxat o'sib boradi.
                    </p>
                </div>

                @if(auth()->user()?->isSuperAdmin())
                    <form method="POST" action="{{ route('admin.kassa.close') }}"
                          onsubmit="return confirm('Kassani yopmoqchimisiz? Bu amalni orqaga qaytarib bo\'lmaydi.')">
                        @csrf
                        <button class="rounded-2xl bg-rose-600 px-6 py-3 text-sm font-black text-white hover:bg-rose-700">
                            Kassani yopish
                        </button>
                    </form>
                @else
                    <span class="rounded-2xl bg-slate-100 px-5 py-3 text-sm font-bold text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                        Kassani faqat super admin yopa oladi
                    </span>
                @endif
            </div>
        </div>

        {{-- Summary cards --}}
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-indigo-200 bg-indigo-50 p-5 shadow-sm dark:border-indigo-900 dark:bg-indigo-950/40">
                <div class="text-sm font-bold text-indigo-700">Jami kassa summasi</div>
                <div class="mt-2 text-2xl font-black text-indigo-700">
                    {{ number_format($summary['grand_total'], 0, '.', ' ') }} so'm
                </div>
            </div>

            @if(auth()->user()?->isSuperAdmin())
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm dark:border-emerald-900 dark:bg-emerald-950/40">
                    <div class="text-sm font-bold text-emerald-700">Jami foyda</div>
                    <div class="mt-2 text-2xl font-black text-emerald-700">
                        {{ number_format($summary['grand_profit'], 0, '.', ' ') }} so'm
                    </div>
                </div>
            @endif

            <div class="rounded-3xl border border-blue-200 bg-blue-50 p-5 shadow-sm dark:border-blue-900 dark:bg-blue-950/40">
                <div class="text-sm font-bold text-blue-700">Kompyuter (vaqt narxi)</div>
                <div class="mt-2 text-2xl font-black text-blue-700">
                    {{ number_format($summary['computer_time_total'], 0, '.', ' ') }} so'm
                </div>
                <div class="mt-1 text-xs text-blue-500">
                    {{ $summary['computers_count'] }} ta kompyuterdan, {{ $summary['sessions_count'] }} ta sessiya
                </div>
            </div>

            <div class="rounded-3xl border border-amber-200 bg-amber-50 p-5 shadow-sm dark:border-amber-900 dark:bg-amber-950/40">
                <div class="text-sm font-bold text-amber-700">Bar / mahsulot savdosi</div>
                <div class="mt-2 text-2xl font-black text-amber-700">
                    {{ number_format($summary['bar_total'], 0, '.', ' ') }} so'm
                </div>
                <div class="mt-1 text-xs text-amber-500">{{ $summary['bar_sales_count'] }} ta chek</div>
            </div>
        </div>

        {{-- Closed computer sessions in this period --}}
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-xl font-black text-slate-900 dark:text-white">
                Shu davrda yopilgan kompyuterlar
            </h2>

            <div class="mt-5 overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-700">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase text-slate-500 dark:bg-slate-800">
                    <tr>
                        <th class="px-4 py-3">PC</th>
                        <th class="px-4 py-3">Ochilgan</th>
                        <th class="px-4 py-3">Yopilgan</th>
                        <th class="px-4 py-3">Davomiylik</th>
                        <th class="px-4 py-3 text-right">Vaqt narxi</th>
                        <th class="px-4 py-3 text-right">Mahsulot</th>
                        <th class="px-4 py-3 text-right">Jami</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($closedSessions as $s)
                        <tr>
                            <td class="px-4 py-3 font-black text-slate-900 dark:text-white">
                                {{ $s->computer?->label }}
                            </td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $s->opened_at?->format('d.m H:i') }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $s->closed_at?->format('d.m H:i') }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                {{ $s->closed_at && $s->opened_at ? $s->opened_at->diffForHumans($s->closed_at, true) : '-' }}
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-blue-700">
                                {{ number_format($s->computer_charge, 0, '.', ' ') }}
                            </td>
                            <td class="px-4 py-3 text-right text-slate-700 dark:text-slate-300">
                                {{ number_format($s->product_total, 0, '.', ' ') }}
                            </td>
                            <td class="px-4 py-3 text-right font-black text-slate-900 dark:text-white">
                                {{ number_format($s->computer_charge, 0, '.', ' ') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                                Bu davrda yopilgan kompyuter yo'q.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Bar sales in this period --}}
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-xl font-black text-slate-900 dark:text-white">
                Shu davrda sotilgan mahsulotlar
            </h2>

            <div class="mt-5 overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-700">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase text-slate-500 dark:bg-slate-800">
                    <tr>
                        <th class="px-4 py-3">Vaqt</th>
                        <th class="px-4 py-3">Kim sotdi</th>
                        <th class="px-4 py-3">Izoh</th>
                        <th class="px-4 py-3">To'lov</th>
                        <th class="px-4 py-3 text-right">Summa</th>
                        @if(auth()->user()?->isSuperAdmin())
                            <th class="px-4 py-3 text-right">Foyda</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($barSales as $sale)
                        <tr>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $sale->paid_at?->format('d.m H:i') }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $sale->user?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-500 dark:text-slate-400">{{ $sale->note ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-500 dark:text-slate-400">{{ $sale->payment_method }}</td>
                            <td class="px-4 py-3 text-right font-black text-slate-900 dark:text-white">
                                {{ number_format($sale->total, 0, '.', ' ') }}
                            </td>
                            @if(auth()->user()?->isSuperAdmin())
                                <td class="px-4 py-3 text-right font-black text-emerald-600">
                                    {{ number_format($sale->profit, 0, '.', ' ') }}
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                Bu davrda savdo yo'q.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{--
            History — FAQAT superadminga ko'rinadi. Controller darajasida
            ham himoyalangan: oddiy admin uchun $history har doim bo'sh
            to'plam bo'lib keladi, shuning uchun bu yerdagi tekshiruv ikki
            karra himoya (defense in depth) vazifasini bajaradi.

            Har bir qator — Alpine bilan ochiladigan/yopiladigan akkordion.
            Boshlanishida (bosilmagan holatda) hozirgi ko'rinishidek oddiy
            qator bo'lib turadi; bossangiz o'sha davrda qaysi mahsulotdan
            qancha va qaysi kompyuterdan qancha pul tushgani ochiladi.
        --}}
        @if(auth()->user()?->isSuperAdmin() && $history->isNotEmpty())
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-xl font-black text-slate-900 dark:text-white">Yopilgan kassalar tarixi</h2>

                <div class="mt-5 space-y-2">
                    @foreach($history as $h)
                        <div x-data="{ open: false }" class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700">

                            {{-- Row header — click to expand --}}
                            <button
                                type="button"
                                @click="open = !open"
                                class="flex w-full flex-col gap-2 bg-slate-50 px-4 py-3 text-left transition hover:bg-slate-100 dark:bg-slate-800 dark:hover:bg-slate-800/70 sm:flex-row sm:items-center sm:justify-between">

                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                         class="h-4 w-4 shrink-0 text-slate-400 transition-transform"
                                         :class="open ? 'rotate-90' : ''">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                    <div class="text-sm text-slate-600 dark:text-slate-300">
                                        {{ $periodStart->timestamp === 0
                                            ? 'Boshidan'
                                            : $periodStart->copy()->addHours(5)->format('d.m.Y H:i') }}
                                       --- {{ $periodEnd->copy()->addHours(5)->format('d.m.Y H:i') }}                                   </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-sm">
                                    <span class="text-slate-500 dark:text-slate-400">
                                        Yopdi: {{ $h->closedBy?->name ?? '-' }}
                                    </span>
                                    <span class="text-blue-700">
                                        Kompyuter: {{ number_format($h->computer_time_total, 0, '.', ' ') }}
                                    </span>
                                    <span class="text-amber-700">
                                        Bar: {{ number_format($h->bar_sales_total, 0, '.', ' ') }}
                                    </span>
                                    <span class="font-black text-slate-900 dark:text-white">
                                        Jami: {{ number_format($h->total, 0, '.', ' ') }} so'm
                                    </span>
                                </div>
                            </button>

                            {{-- Expanded breakdown --}}
                            <div x-show="open" x-cloak x-transition class="border-t border-slate-200 p-4 dark:border-slate-700">
                                <div class="grid gap-4 md:grid-cols-2">

                                    {{-- Products breakdown --}}
                                    <div>
                                        <h3 class="mb-2 text-sm font-black text-slate-900 dark:text-white">
                                            Mahsulotlar bo'yicha
                                        </h3>

                                        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                                            <table class="w-full text-left text-xs">
                                                <thead class="bg-slate-100 uppercase text-slate-500 dark:bg-slate-800">
                                                <tr>
                                                    <th class="px-3 py-2">Mahsulot</th>
                                                    <th class="px-3 py-2 text-right">Miqdor</th>
                                                    <th class="px-3 py-2 text-right">Summa</th>
                                                </tr>
                                                </thead>
                                                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                                @forelse($h->breakdown['products'] as $product)
                                                    <tr>
                                                        <td class="px-3 py-2 font-bold text-slate-800 dark:text-slate-200">
                                                            {{ $product->product_name }}
                                                        </td>
                                                        <td class="px-3 py-2 text-right text-slate-600 dark:text-slate-300">
                                                            {{ $product->total_quantity }}
                                                        </td>
                                                        <td class="px-3 py-2 text-right font-black text-slate-900 dark:text-white">
                                                            {{ number_format($product->total_revenue, 0, '.', ' ') }}
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="3" class="px-3 py-4 text-center text-slate-500">
                                                            Bu davrda mahsulot sotilmagan.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    {{-- Computers breakdown --}}
                                    <div>
                                        <h3 class="mb-2 text-sm font-black text-slate-900 dark:text-white">
                                            Kompyuterlar bo'yicha
                                        </h3>

                                        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                                            <table class="w-full text-left text-xs">
                                                <thead class="bg-slate-100 uppercase text-slate-500 dark:bg-slate-800">
                                                <tr>
                                                    <th class="px-3 py-2">Kompyuter</th>
                                                    <th class="px-3 py-2 text-right">Sessiya</th>
                                                    <th class="px-3 py-2 text-right">Summa</th>
                                                </tr>
                                                </thead>
                                                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                                @forelse($h->breakdown['computers'] as $computer)
                                                    <tr>
                                                        <td class="px-3 py-2 font-bold text-slate-800 dark:text-slate-200">
                                                            {{ $computer['label'] }}
                                                        </td>
                                                        <td class="px-3 py-2 text-right text-slate-600 dark:text-slate-300">
                                                            {{ $computer['sessions_count'] }}
                                                        </td>
                                                        <td class="px-3 py-2 text-right font-black text-slate-900 dark:text-white">
                                                            {{ number_format($computer['total'], 0, '.', ' ') }}
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="3" class="px-3 py-4 text-center text-slate-500">
                                                            Bu davrda kompyuter yopilmagan.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

@endsection
