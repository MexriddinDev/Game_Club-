@extends('layouts.app', ['title' => 'Mahsulotlar'])

@section('content')

    <div class="space-y-6">

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white">
                        Mahsulotlar
                    </h1>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Ombordagi mahsulotlar va taxminiy yetish muddati.
                    </p>
                </div>

                @if(auth()->user()?->isSuperAdmin())
                    <a href="{{ route('admin.products.create') }}"
                       class="rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-black text-white hover:bg-indigo-700">
                        Mahsulot qo‘shish
                    </a>
                @endif
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="text-sm font-bold text-slate-500">Jami qoldiq</div>
                <div class="mt-2 text-2xl font-black text-slate-900 dark:text-white">
                    {{ number_format($totalStockQuantity, 0, '.', ' ') }}
                </div>
            </div>

            @if(auth()->user()?->isSuperAdmin())
                <div class="rounded-3xl border border-rose-200 bg-rose-50 p-5 shadow-sm dark:border-rose-900 dark:bg-rose-950/40">
                    <div class="text-sm font-bold text-rose-700">Umumiy tannarx</div>
                    <div class="mt-2 text-2xl font-black text-rose-700">
                        {{ number_format($totalStockCostAmount, 0, '.', ' ') }} so‘m
                    </div>
                </div>
            @endif

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="text-sm font-bold text-slate-500">Sotuv summasi</div>
                <div class="mt-2 text-2xl font-black text-slate-900 dark:text-white">
                    {{ number_format($totalStockSaleAmount, 0, '.', ' ') }} so‘m
                </div>
            </div>

            @if(auth()->user()?->isSuperAdmin())
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm dark:border-emerald-900 dark:bg-emerald-950/40">
                    <div class="text-sm font-bold text-emerald-700">Qolgan foyda</div>
                    <div class="mt-2 text-2xl font-black text-emerald-700">
                        {{ number_format($totalStockProfitAmount, 0, '.', ' ') }} so‘m
                    </div>
                </div>
            @endif

            <div class="rounded-3xl border border-indigo-200 bg-indigo-50 p-5 shadow-sm dark:border-indigo-900 dark:bg-indigo-950/40">
                <div class="text-sm font-bold text-indigo-700">Taxminiy yetadi</div>
                <div class="mt-2 text-2xl font-black text-indigo-700">
                    {{ $stockEstimatedDaysTotal ? number_format($stockEstimatedDaysTotal, 0, '.', ' ') . ' kun' : 'Hisoblanmadi' }}
                </div>
            </div>

        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Rasm</th>
                        <th class="px-5 py-4">Nomi</th>
                        <th class="px-5 py-4">SKU</th>

                        @if(auth()->user()?->isSuperAdmin())
                            <th class="px-5 py-4">Tan narx</th>
                        @endif

                        <th class="px-5 py-4">Sotish narxi</th>
                        <th class="px-5 py-4">Qoldiq</th>

                        @if(auth()->user()?->isSuperAdmin())
                            <th class="px-5 py-4">Foyda</th>
                        @endif

                        <th class="px-5 py-4">30 kunda sotildi</th>
                        <th class="px-5 py-4">Taxminan yetadi</th>
                        <th class="px-5 py-4">Holat</th>

                        @if(auth()->user()?->isSuperAdmin())
                            <th class="px-5 py-4 text-right">Amal</th>
                        @endif
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">

                            <td class="px-5 py-4">
                                @if($product->image_path)
                                    <img
                                        src="{{ asset('storage/'.$product->image_path) }}"
                                        alt="{{ $product->name }}"
                                        class="h-16 w-16 rounded-2xl border border-slate-200 object-cover dark:border-slate-700">
                                @else
                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-center text-[11px] font-bold text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                                        Rasm yo‘q
                                    </div>
                                @endif
                            </td>

                            <td class="px-5 py-4 font-black text-slate-900 dark:text-white">
                                {{ $product->name }}
                            </td>

                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ $product->sku ?? 'Yo‘q' }}
                            </td>

                            @if(auth()->user()?->isSuperAdmin())
                                <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                    {{ number_format($product->cost_price, 0, '.', ' ') }}
                                </td>
                            @endif

                            <td class="px-5 py-4 font-bold text-slate-900 dark:text-white">
                                {{ number_format($product->sale_price, 0, '.', ' ') }}
                            </td>

                            <td class="px-5 py-4 font-bold text-slate-900 dark:text-white">
                                {{ number_format($product->stock_quantity, 0, '.', ' ') }}
                            </td>

                            @if(auth()->user()?->isSuperAdmin())
                                <td class="px-5 py-4 font-bold text-emerald-600">
                                    {{ number_format(($product->sale_price - $product->cost_price) * $product->stock_quantity, 0, '.', ' ') }}
                                </td>
                            @endif

                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ number_format($product->sold_last_30, 0, '.', ' ') }}
                            </td>

                            <td class="px-5 py-4 font-black text-indigo-700">
                                {{ $product->estimated_days_left ? number_format($product->estimated_days_left, 0, '.', ' ') . ' kun' : 'Sotuv yo‘q' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($product->is_active)
                                    <span class="rounded-xl bg-emerald-100 px-3 py-1 text-xs font-black text-emerald-700">
                                        Faol
                                    </span>
                                @else
                                    <span class="rounded-xl bg-rose-100 px-3 py-1 text-xs font-black text-rose-700">
                                        Nofaol
                                    </span>
                                @endif
                            </td>

                            @if(auth()->user()?->isSuperAdmin())
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-black text-white hover:bg-indigo-700">
                                            Tahrirlash
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.products.destroy', $product) }}"
                                              onsubmit="return confirm('O‘chirishni tasdiqlaysizmi?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="rounded-xl bg-rose-600 px-3 py-2 text-xs font-black text-white hover:bg-rose-700">
                                                O‘chirish
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()?->isSuperAdmin() ? 11 : 8 }}"
                                class="px-5 py-10 text-center text-slate-500">
                                Mahsulot yo‘q.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                    <tfoot class="bg-slate-100 font-black dark:bg-slate-800">
                    <tr>
                        <td class="px-5 py-4"></td>

                        <td class="px-5 py-4 text-slate-900 dark:text-white" colspan="2">
                            JAMI
                        </td>

                        @if(auth()->user()?->isSuperAdmin())
                            <td class="px-5 py-4 text-rose-600">
                                {{ number_format($totalStockCostAmount, 0, '.', ' ') }}
                            </td>
                        @endif

                        <td class="px-5 py-4 text-slate-900 dark:text-white">
                            {{ number_format($totalStockSaleAmount, 0, '.', ' ') }}
                        </td>

                        <td class="px-5 py-4 text-slate-900 dark:text-white">
                            {{ number_format($totalStockQuantity, 0, '.', ' ') }}
                        </td>

                        @if(auth()->user()?->isSuperAdmin())
                            <td class="px-5 py-4 text-emerald-600">
                                {{ number_format($totalStockProfitAmount, 0, '.', ' ') }}
                            </td>
                        @endif

                        <td class="px-5 py-4 text-slate-900 dark:text-white">
                            {{ number_format($soldLast30Total, 0, '.', ' ') }}
                        </td>

                        <td class="px-5 py-4 text-indigo-700">
                            {{ $stockEstimatedDaysTotal ? number_format($stockEstimatedDaysTotal, 0, '.', ' ') . ' kun' : 'Hisoblanmadi' }}
                        </td>

                        <td class="px-5 py-4"></td>

                        @if(auth()->user()?->isSuperAdmin())
                            <td class="px-5 py-4"></td>
                        @endif
                    </tr>
                    </tfoot>
                </table>
            </div>

            <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-800">
                {{ $products->links() }}
            </div>
        </div>

    </div>

@endsection
