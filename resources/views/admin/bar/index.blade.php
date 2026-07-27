@extends('layouts.app', ['title' => 'Bar savdosi'])

@section('content')

    <div class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

            <h1 class="text-2xl font-black text-slate-900 dark:text-white">
                Bar savdosi
            </h1>

            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Mahsulot nomi yoki SKU orqali qidiring, miqdorni kiriting va sotuvni saqlang.
            </p>

            @if(($soldOutProducts ?? collect())->isNotEmpty())
                <div x-data="{ openSoldOut: false }" class="mt-5">


                    <div
                        x-show="openSoldOut"
                        x-transition
                        class="mt-3 rounded-3xl border border-rose-300 bg-rose-50 p-4 shadow-sm dark:border-rose-900 dark:bg-rose-950/30">

                        <div class="mb-3 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-base font-black text-rose-800 dark:text-rose-200">
                                    Tugagan mahsulotlar
                                </h2>

                                <p class="text-xs font-bold text-rose-700 dark:text-rose-300">
                                    Bu mahsulotlar sotuv qismida ko'rinmaydi.
                                </p>
                            </div>

                            <button
                                type="button"
                                @click="openSoldOut = false"
                                class="self-start rounded-xl bg-rose-600 px-3 py-1.5 text-xs font-black text-white hover:bg-rose-700 sm:self-auto">
                                Yopish
                            </button>
                        </div>

                        <div class="max-h-72 overflow-y-auto pr-1">
                            <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach($soldOutProducts as $soldOutProduct)
                                    <div class="flex items-center gap-3 rounded-2xl border border-rose-200 bg-white p-3 dark:border-rose-900 dark:bg-slate-900">
                                        @if($soldOutProduct->image_path)
                                            <img
                                                src="{{ asset('storage/'.$soldOutProduct->image_path) }}"
                                                alt="{{ $soldOutProduct->name }}"
                                                class="h-12 w-12 rounded-xl object-cover opacity-70">
                                        @else
                                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-100 text-[10px] font-bold text-rose-500 dark:bg-rose-950 dark:text-rose-300">
                                                Rasm yo'q
                                            </div>
                                        @endif

                                        <div class="min-w-0 flex-1">
                                            <div class="truncate font-black text-slate-900 dark:text-white">
                                                {{ $soldOutProduct->name }}
                                            </div>

                                            <div class="text-xs font-bold text-rose-600">
                                                Qoldiq: {{ $soldOutProduct->stock_quantity }}
                                            </div>
                                        </div>

                                        <span class="rounded-full bg-rose-100 px-2 py-1 text-[10px] font-black text-rose-700 dark:bg-rose-950 dark:text-rose-300">
                                            Tugagan
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('admin.bar.sales.store') }}"
                  class="mt-6 space-y-5"
                  x-data="barSale()">

                @csrf

                <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <label class="block flex-1">
                        <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                            Mahsulot qidirish
                        </span>

                        <input
                            type="text"
                            x-model="search"
                            placeholder="Nomi yoki SKU bo'yicha qidiring..."
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-emerald-600 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </label>

                    <button
                        type="button"
                        @click="showProducts = !showProducts"
                        class="rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-black text-white hover:bg-indigo-700">

                        <span x-show="!showProducts">
                            Mahsulotlarni ko'rish
                        </span>

                        <span x-show="showProducts">
                            Mahsulotlarni yopish
                        </span>
                    </button>
                </div>

                <div
                    x-show="showProducts || search.trim() !== '' || selectedProducts.length > 0"
                    x-transition
                    class="rounded-3xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-950">

                    <div class="mb-4">
                        <h2 class="text-lg font-black text-slate-900 dark:text-white">
                            Mahsulotlar
                        </h2>

                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Rasmli mahsulotlar. Miqdor kiritsangiz savdoga qo'shiladi.
                        </p>
                    </div>

                    <div class="max-h-[560px] overflow-y-auto pr-1">
                        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">

                            @foreach($products as $product)
                                @continue($product->stock_quantity <= 0)

                                <div
                                    class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-xl dark:border-slate-700 dark:bg-slate-900"
                                    x-show="
                                        showProducts
                                        ||
                                        selectedProducts.includes('{{ $product->id }}')
                                        ||
                                        (
                                            search.trim() !== ''
                                            &&
                                            (
                                                '{{ mb_strtolower($product->name) }}'.includes(search.toLowerCase())
                                                ||
                                                '{{ mb_strtolower($product->sku ?? '') }}'.includes(search.toLowerCase())
                                            )
                                        )
                                    ">

                                    @if($product->image_path)
                                        <img
                                            src="{{ asset('storage/'.$product->image_path) }}"
                                            alt="{{ $product->name }}"
                                            class="mb-3 h-32 w-full rounded-2xl object-cover">
                                    @else
                                        <div class="mb-3 flex h-32 w-full items-center justify-center rounded-2xl bg-slate-200 text-sm font-bold text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                            Rasm yo'q
                                        </div>
                                    @endif

                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <div class="font-black text-slate-900 dark:text-white">
                                                {{ $product->name }}
                                            </div>

                                            <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                SKU: {{ $product->sku ?? 'Yo`q' }}
                                            </div>

                                            <div class="mt-1 text-xs font-bold text-slate-500 dark:text-slate-400">
                                                Qoldiq: {{ $product->stock_quantity }}
                                            </div>

                                            @if(auth()->user()?->isSuperAdmin())
                                                <div class="mt-1 text-xs font-bold text-emerald-600">
                                                    Foyda:
                                                    {{ number_format($product->sale_price - $product->cost_price,0,'.',' ') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="text-right font-black text-slate-900 dark:text-white">
                                            {{ number_format($product->sale_price,0,'.',' ') }}

                                            <div class="text-xs font-bold text-slate-500">
                                                so'm
                                            </div>
                                        </div>
                                    </div>

                                    <input
                                        type="number"
                                        min="0"
                                        max="{{ $product->stock_quantity }}"
                                        name="quantities[{{ $product->id }}]"
                                        value="0"
                                        data-price="{{ $product->sale_price }}"
                                        @input="recalculate(); markSelected('{{ $product->id }}', $event.target.value)"
                                        class="mt-4 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-center text-lg font-black text-slate-900 focus:border-emerald-600 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                <div
                    x-show="!showProducts && search.trim() === '' && selectedProducts.length === 0"
                    class="rounded-2xl border border-slate-200 bg-slate-50 p-5 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400">

                    Mahsulot tanlash uchun qidiruvdan foydalaning yoki Mahsulotlarni ko'rish tugmasini bosing.

                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <label class="block">
                        <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                            To'lov turi
                        </span>

                        <select
                            name="payment_method"
                            required
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-emerald-600 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                            <option value="cash">Naqd</option>
                            <option value="card">Terminal/karta</option>
                            <option value="click">Click</option>
                            <option value="payme">Payme</option>
                            <option value="transfer">Transfer</option>

                        </select>
                    </label>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800">
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-500">
                            Jami
                        </div>

                        <div class="mt-1 text-3xl font-black text-slate-900 dark:text-white" x-text="format(total)">
                            0
                        </div>
                    </div>
                </div>

                <label class="block">
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                        Izoh
                    </span>

                    <textarea
                        name="note"
                        rows="2"
                        class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-emerald-600 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white"></textarea>
                </label>

                <button class="w-full rounded-2xl bg-emerald-600 px-6 py-4 font-black text-white hover:bg-emerald-700">
                    Sotuvni saqlash
                </button>
            </form>
        </section>

        <aside class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

            <h2 class="text-xl font-black text-slate-900 dark:text-white">
                Kassa yopilguncha bo'lgan bar savdosi
            </h2>

            <div class="mt-4 grid gap-3">
                <div class="rounded-2xl bg-slate-100 p-4 dark:bg-slate-800">
                    <div class="text-xs font-bold uppercase text-slate-500">
                        Kassa yopilguncha bo'lgan jami bar savdosi
                    </div>

                    <div class="mt-1 text-2xl font-black text-slate-900 dark:text-white">
                        {{ number_format($todayBarTotal ?? 0,0,'.',' ') }} so'm
                    </div>
                </div>

                @if(auth()->user()?->isSuperAdmin())
                    <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-500/10">
                        <div class="text-xs font-bold uppercase text-emerald-700">
                            Kassa yopilguncha bo'lgan jami bar foydasi
                        </div>

                        <div class="mt-1 text-2xl font-black text-emerald-700">
                            {{ number_format($todayBarProfit ?? 0,0,'.',' ') }} so'm
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-5 space-y-3">
                @forelse($sales as $sale)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800">

                        <div class="flex justify-between gap-3">
                            <div>
                                <div class="font-black text-slate-900 dark:text-white">
                                    {{ number_format($sale->total,0,'.',' ') }}
                                    so'm
                                </div>

                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $sale->payment_method }}
                                    �
                                    {{ $sale->paid_at?->timezone('Asia/Tashkent')->format('H:i') }}
                                    �
                                    {{ $sale->user?->name }}
                                </div>
                            </div>

                            @if(auth()->user()?->isSuperAdmin())
                                <div class="text-right text-xs font-bold text-emerald-600">
                                    Foyda:
                                    {{ number_format($sale->profit,0,'.',' ') }}
                                </div>
                            @endif
                        </div>

                        <div class="mt-3 space-y-2">
                            @foreach($sale->items as $item)
                                <div class="flex items-center gap-3 rounded-2xl bg-white p-2 dark:bg-slate-900">

                                    @if($item->product?->image_path)
                                        <img
                                            src="{{ asset('storage/'.$item->product->image_path) }}"
                                            alt="{{ $item->product_name }}"
                                            class="h-14 w-14 rounded-xl object-cover">
                                    @else
                                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-slate-200 text-[10px] font-bold text-slate-500 dark:bg-slate-700 dark:text-slate-300">
                                            Rasm yo'q
                                        </div>
                                    @endif

                                    <div class="min-w-0 flex-1">
                                        <div class="truncate font-black text-slate-900 dark:text-white">
                                            {{ $item->product_name }}
                                        </div>

                                        <div class="text-xs text-slate-500 dark:text-slate-400">
                                            Miqdor: {{ $item->quantity }}

                                            {{ number_format($item->line_total,0,'.',' ') }} so'm
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400">Sotuv yo'q.
                    </p>
                @endforelse
            </div>

            <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-100 p-4 dark:border-slate-700 dark:bg-slate-800">
                <div class="font-black text-slate-900 dark:text-white">
                    JAMI:
                    {{ number_format($todayBarTotal ?? 0,0,'.',' ') }} so'm
                </div>

                @if(auth()->user()?->isSuperAdmin())
                    <div class="mt-1 font-black text-emerald-600">
                        FOYDA:
                        {{ number_format($todayBarProfit ?? 0,0,'.',' ') }} so'm
                    </div>
                @endif
            </div>
        </aside>
    </div>

@endsection

@push('scripts')
    <script>
        function barSale() {
            return {
                total: 0,
                search: '',
                showProducts: false,
                selectedProducts: [],

                markSelected(id, value) {
                    const quantity = Number(value) || 0;

                    if (quantity > 0) {
                        if (!this.selectedProducts.includes(id)) {
                            this.selectedProducts.push(id);
                        }
                    } else {
                        this.selectedProducts = this.selectedProducts.filter(item => item !== id);
                    }
                },

                recalculate() {
                    let sum = 0;

                    document.querySelectorAll('input[name^="quantities"]').forEach(input => {
                        sum += (Number(input.value) || 0) * (Number(input.dataset.price) || 0);
                    });

                    this.total = sum;
                },

                format(value) {
                    return new Intl.NumberFormat('uz-UZ').format(value) + ' so`m';
                }
            }
        }
    </script>
@endpush
