@extends('layouts.app', ['title' => 'Kompyuterlar'])

@section('content')

    <div x-data="computersPage(@json($openSessionIds), @json($busyComputerIds))" class="w-full max-w-none px-4 sm:px-6 lg:px-8 py-4">

        <h1 class="text-xl md:text-2xl font-black mb-3 text-white">Kompyuterlar</h1>

        <div class="flex flex-col xl:flex-row gap-4 w-full">

            <!-- main column: computer grid -->
            <div class="flex-1 min-w-0">
                <div class="grid gap-4 grid-cols-3 sm:grid-cols-4 lg:grid-cols-5">
                    @foreach($computers as $computer)
                        <div @click.prevent="openModal({{ $computer->id }}, '{{ addslashes($computer->label) }}')"
                             x-bind:class="openIds.includes({{ $computer->id }}) ? 'border-emerald-400 bg-emerald-900/10' : (busyIds.includes({{ $computer->id }}) ? 'border-rose-400 bg-rose-900/10' : 'border-slate-700 bg-slate-800')"
                             class="group relative flex min-h-[190px] w-full cursor-pointer flex-col justify-between overflow-hidden rounded-2xl border-2 p-4 text-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">

                            <!-- header: icon + title on top (full width, never shares space with the badge, so long labels like PC-10 never truncate) -->
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-700/80">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white/90" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2" stroke-width="1.5" />
                                                <path d="M8 21h8" stroke-width="1.5" />
                                                <path d="M12 17v4" stroke-width="1.5" />
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
{{--                                            <div class="truncate text-base font-black leading-tight text-white/90">#{{ $computer->number }}</div>--}}
                                            <div class="truncate text-xs text-slate-400">{{ $computer->label }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-2 flex">
                                    <div class="flex shrink-0 items-center gap-1.5 rounded-full bg-black/30 px-2.5 py-1">
                                        <span x-show="openIds.includes({{ $computer->id }})" class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        <span x-show="!openIds.includes({{ $computer->id }}) && busyIds.includes({{ $computer->id }})" class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
                                        <span x-show="!openIds.includes({{ $computer->id }}) && !busyIds.includes({{ $computer->id }})" class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>

                                        <span x-show="openIds.includes({{ $computer->id }})" class="text-xs font-bold text-emerald-400">Ochiq</span>
                                        <span x-show="!openIds.includes({{ $computer->id }}) && busyIds.includes({{ $computer->id }})" class="text-xs font-bold text-rose-400">Band</span>
                                        <span x-show="!openIds.includes({{ $computer->id }}) && !busyIds.includes({{ $computer->id }})" class="text-xs font-bold text-slate-400">Yopiq</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-center w-full h-full">
                                <div class="text-4xl font-black text-white">
                                    {{ $computer->number }}
                                </div>
                            </div>
{{--                            <div class="truncate text-sm text-slate-300">Stol: {{ $computer->desk?->name }}</div>--}}

                            <div class="border-t border-white/10 pt-2">
                                <div class="text-right text-xs text-white/60">Sotilgan: {{ number_format($sessionTotals[$computer->id] ?? 0,0,'.',' ') }} so'm</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- right column: closed sessions summary -->
            <div class="w-full shrink-0 xl:w-80">
                <div class="xl:sticky xl:top-6">
                    <h3 class="mb-3 text-base font-black text-white">So'nggi yopilgan kompyuterlar</h3>
                    <div class="max-h-[80vh] space-y-2 overflow-y-auto pr-1">
                        @foreach($recentClosed as $s)
                            <div x-data="{ open: false }" class="rounded-xl border border-slate-700 bg-slate-800 p-3">
                                <div class="flex cursor-pointer items-start justify-between gap-3" @click="open = !open">
                                    <div class="min-w-0">
                                        <div class="truncate text-sm font-bold text-white">Kompyuter #{{ $s->computer->number }} {{ $s->computer->label }}</div>
                                        <div class="text-[11px] text-slate-400">Ochilgan: {{ $s->opened_at?->toDateTimeString() }}</div>
                                        <div class="text-[11px] text-slate-400">Yopilgan: {{ $s->closed_at?->toDateTimeString() }}</div>
                                    </div>
                                    <div class="shrink-0 text-right text-sm font-black text-white">{{ number_format($s->total ?? 0,0,'.',' ') }} so'm</div>
                                </div>
                                <div class="mt-2 flex items-center justify-between">
                                    @if(auth()->user()?->isSuperAdmin())
                                        <div class="text-xs text-emerald-400">Foyda: {{ number_format($s->profit ?? 0,0,'.',' ') }} so'm</div>
                                    @endif
                                    <button type="button" @click="open = !open" class="text-[11px] font-bold text-slate-400 hover:text-white">
                                        <span x-show="!open">Sotilganlarni ko'rish ▾</span>
                                        <span x-show="open" x-cloak>Yopish ▴</span>
                                    </button>
                                </div>

                                <div x-show="open" x-cloak class="mt-2 space-y-1.5 border-t border-white/10 pt-2">
                                    @forelse($s->items as $item)
                                        <div class="flex items-center justify-between gap-3 text-xs">
                                            <div class="min-w-0 truncate text-slate-200">{{ $item->product_name }} <span class="text-slate-500">× {{ $item->quantity }}</span></div>
                                            <div class="shrink-0 font-bold text-white">{{ number_format($item->line_total ?? 0,0,'.',' ') }} so'm</div>
                                        </div>
                                    @empty
                                        <div class="text-xs text-slate-500">Hech qanday mahsulot sotilmagan.</div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-3">
                        <a href="#" class="text-sm font-bold text-emerald-400 hover:text-emerald-300">Ko'proq</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- modal -->
        <div id="computer-modal" x-show="showModal" x-cloak style="display:none" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/60" @click="closeModal"></div>

            <div class="relative z-10 flex max-h-[90vh] w-full max-w-5xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-slate-900 dark:text-white">

                <!-- modal header -->
                <div class="flex items-start justify-between gap-4 border-b border-slate-200 p-5 dark:border-slate-700">
                    <div class="min-w-0">
                        <h2 class="truncate text-lg font-black">Kompyuter — <span x-text="modalComputer"></span></h2>
                        <div class="text-sm text-slate-500 dark:text-slate-400" x-text="modalOpened"></div>
                        <template x-if="showSummary">
                            <div class="mt-3 max-w-md rounded-xl bg-slate-100 p-3 text-sm text-slate-800 dark:bg-slate-700 dark:text-white/90">
                                <div class="font-bold">Sotuvlar hisobotı</div>
                                <div x-text="modalSummary.opened_at ? ('Ochilgan: ' + modalSummary.opened_at) : ''"></div>
                                <div x-text="modalSummary.closed_at ? ('Yopilgan: ' + modalSummary.closed_at) : ''"></div>
                                <div x-text="modalSummary.duration_seconds ? ('Davomiyligi: ' + Math.round(modalSummary.duration_seconds/60) + ' daqiqa') : ''"></div>
                                <div class="mt-2 font-black" x-text="modalSummary.total ? ('Jami: ' + (new Intl.NumberFormat('uz-UZ').format(modalSummary.total) + ' so`m')) : ''"></div>
                            </div>
                        </template>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <button x-show="!modalIsOpen" @click="openComputerModal()" class="rounded-xl bg-emerald-600 px-3 py-1.5 font-black text-white hover:bg-emerald-500">Ochish</button>
                        <button x-show="modalIsOpen" @click="closeComputerModal()" class="rounded-xl bg-rose-600 px-3 py-1.5 font-black text-white hover:bg-rose-500">Yopish</button>
                        <button class="rounded-xl bg-slate-500 px-3 py-1.5 font-black text-white hover:bg-slate-400" @click="closeModal">X</button>
                    </div>
                </div>

                <!-- modal body -->
                <div class="grid flex-1 grid-cols-1 gap-6 overflow-y-auto p-5 md:grid-cols-2">
                    <div class="min-w-0">
                        <label class="mb-3 block">
                            <input type="text" x-model="search" placeholder="Mahsulotni qidiring..." class="w-full rounded-2xl border border-slate-300 px-3 py-2 text-slate-800">
                        </label>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            <template x-for="product in displayedProducts()" :key="product.id">
                                <div class="flex flex-col rounded-2xl border border-slate-700 bg-slate-800 p-3 text-white">
                                    <div class="mb-2 flex h-24 w-full items-center justify-center overflow-hidden rounded-md bg-slate-100">
                                        <img :src="product.image_url || '/images/placeholder.png'" onerror="this.onerror=null;this.src='/images/placeholder.png'" class="h-full w-full object-cover" alt="">
                                    </div>
                                    <div class="truncate font-black" x-text="product.name"></div>
                                    <div class="text-xs text-slate-400">Qoldiq: <span x-text="product.stock_quantity"></span></div>
                                    <div class="mt-auto text-right font-black"><span x-text="formatPrice(product.sale_price)"></span></div>

                                    <input type="number" min="0" x-model.number="quantities[product.id]" placeholder="0" class="mt-2 w-full rounded-2xl border border-slate-300 px-3 py-2 text-slate-800">
                                </div>
                            </template>
                        </div>

                        <div class="mt-2">
                            <template x-if="!search && productsList.length > 6">
                                <button @click="showMore = !showMore" class="text-sm font-bold text-emerald-400 hover:text-emerald-300"><span x-text="showMore ? 'Kamroq mahsulot' : 'Ko\'proq mahsulot'"></span></button>
                            </template>
                        </div>

                        <div class="mt-4 flex items-center gap-3 border-t border-slate-200 pt-4 dark:border-slate-700">
                            <div class="flex-1 text-right font-black">Jami: <span x-text="formatPrice(total)"></span></div>
                            <button @click.prevent="sellSelected()" class="shrink-0 rounded-2xl bg-emerald-600 px-4 py-2 font-black text-white hover:bg-emerald-500">Mahsulot qo'shish</button>
                        </div>
                    </div>

                    <div class="min-w-0">
                        <h3 class="mb-2 font-black">Sotilgan mahsulotlar</h3>
                        <div class="max-h-[60vh] space-y-3 overflow-y-auto pr-1 md:max-h-none">
                            <template x-for="item in sessionItems" :key="item.id">
                                <div class="flex items-center justify-between gap-3 rounded-2xl p-3" :class="itemBgClass(item)">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-md bg-white">
                                            <img :src="item.image_url || '/images/placeholder.png'" onerror="this.onerror=null;this.src='/images/placeholder.png'" class="h-full w-full object-cover" alt="">
                                        </div>
                                        <div class="min-w-0">
                                            <div class="truncate font-black" x-text="item.product_name"></div>
                                            <div class="text-xs text-slate-400">Miqdor: <span x-text="item.quantity"></span></div>
                                        </div>
                                    </div>

                                    <div class="shrink-0 text-right">
                                        <div class="font-black" x-text="formatPrice(item.line_total)"></div>
                                        <div class="text-xs text-slate-400"><span x-text="formatPrice(item.unit_price)"></span></div>
                                    </div>
                                </div>
                            </template>

                            <div x-show="sessionItems.length === 0" class="text-sm text-slate-500">Hech qanday mahsulot qo'shilmagan.</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection

@push('head')
    <script>
        window.computersPage = function (openIds = [], busyIds = []) {
            return {
                // state
                openIds: openIds || [],
                busyIds: busyIds || [],

                showModal: false,
                showSummary: false,
                modalSummary: null,
                modalComputer: '',
                modalComputerId: null,
                modalOpened: '',
                modalShowUrl: '#',
                modalIsOpen: false,

                productsLoaded: false,
                productsList: [],
                quantities: {},
                sessionItems: [],
                total: 0,
                search: '',
                showMore: false,

                formatPrice(value) {
                    return new Intl.NumberFormat('uz-UZ').format(value) + ' so`m';
                },

                itemBgClass(item) {
                    return 'bg-emerald-50 text-emerald-700';
                },

                // displayedProducts: respects search and showMore
                displayedProducts() {
                    const q = (this.search || '').toLowerCase().trim();
                    if (q.length > 0) {
                        return this.productsList.filter(p => p.name.toLowerCase().includes(q)).slice(0, 100);
                    }

                    // no search: show 6 by default, expandable
                    if (this.showMore) return this.productsList.slice(0, 1000);
                    return this.productsList.slice(0, 6);
                },

                async openModal(id, label) {
                    this.showSummary = false;
                    this.modalSummary = null;

                    this.modalComputerId = id;
                    this.modalComputer = label;
                    this.modalShowUrl = '/admin/computers/' + id;
                    this.quantities = {};
                    this.total = 0;

                    if (! this.productsLoaded) await this.loadProducts();
                    await this.loadSession();

                    this.showModal = true;
                    // ensure DOM visible even if Alpine had trouble
                    const el = document.getElementById('computer-modal');
                    if (el) el.style.display = 'flex';
                },

                closeModal() {
                    this.showModal = false;
                    this.sessionItems = [];
                    this.quantities = {};
                    this.total = 0;
                    this.showSummary = false;
                    this.modalSummary = null;
                    const el = document.getElementById('computer-modal');
                    if (el) el.style.display = 'none';
                },


                async loadProducts() {
                    try {
                        const res = await fetch('/admin/computers/products', { headers: { 'Accept': 'application/json' } });
                        const data = await res.json();
                        console.log('loadProducts response', data);
                        this.productsList = data;
                        this.productsLoaded = true;
                    } catch (e) { console.error(e); this.productsList = []; }
                },

                async loadSession() {
                    if (! this.modalComputerId) return;
                    try {
                        const res = await fetch(`/admin/computers/${this.modalComputerId}/session`, { headers: { 'Accept': 'application/json' } });
                        const data = await res.json();
                        console.log('loadSession response', data);
                        this.sessionItems = (data.items || []).map(i => ({ ...i }));
                        this.total = data.total || 0;
                        this.modalOpened = data.opened_at ? ('Ochilgan: ' + data.opened_at) : '';
                        this.modalIsOpen = !!data.opened_at;

                        // keep global openIds in sync
                        if (this.modalIsOpen && !this.openIds.includes(this.modalComputerId)) {
                            this.openIds.push(this.modalComputerId);
                        }
                        if (!this.modalIsOpen) {
                            this.openIds = this.openIds.filter(x => x !== this.modalComputerId);
                        }
                    } catch (e) { console.error(e); }
                },

                async openComputerModal() {
                    if (! this.modalComputerId) return;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const res = await fetch(`/admin/computers/${this.modalComputerId}/open`, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        });

                        if (res.ok) {
                            this.modalIsOpen = true;
                            if (!this.openIds.includes(this.modalComputerId)) this.openIds.push(this.modalComputerId);
                            await this.loadSession();
                        } else {
                            const text = await res.text();
                            let msg = text;
                            try { const json = JSON.parse(text); msg = json.message || JSON.stringify(json); } catch (e) {}
                            alert('Ochishda xatolik: ' + msg);
                        }
                    } catch (e) { console.error(e); alert('Ochishda xatolik'); }
                },

                async closeComputerModal() {
                    if (! this.modalComputerId) return;
                    if (! confirm('Haqiqatan ham kompyuterni yopmoqchimisiz?')) return;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const res = await fetch(`/admin/computers/${this.modalComputerId}/close`, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        });

                        if (res.ok) {
                            // try parse JSON summary
                            try {
                                const data = await res.json();
                                this.modalIsOpen = false;
                                this.modalSummary = data.summary || data;
                                // if server returned final items/total, keep them
                                if (data.items) this.sessionItems = data.items;
                                if (data.total) this.total = data.total;
                                this.showSummary = true;
                            } catch (e) {
                                // not JSON or no summary
                                this.modalIsOpen = false;
                                this.sessionItems = [];
                                this.total = 0;
                            }

                            this.openIds = this.openIds.filter(x => x !== this.modalComputerId);
                        } else {
                            const text = await res.text();
                            alert('Yopishda xatolik: ' + text);
                        }
                    } catch (e) { console.error(e); alert('Yopishda xatolik'); }
                },

                async sellSelected() {
                    if (! this.modalComputerId) return alert('Avval kompyuterni tanlang');

                    const payload = {};
                    for (const key in this.quantities) {
                        const q = Number(this.quantities[key] || 0);
                        if (q > 0) payload[`quantities[${key}]`] = q;
                    }

                    if (Object.keys(payload).length === 0) return alert('Kamida bitta mahsulot tanlang');

                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const form = new URLSearchParams();
                        for (const k in payload) form.append(k, payload[k]);

                        const res = await fetch(`/admin/computers/${this.modalComputerId}/sell`, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: form.toString(),
                        });

                        if (res.ok) {
                            await this.loadProducts();
                            await this.loadSession();
                            this.quantities = {};
                        } else {
                            const text = await res.text();
                            let msg = text;
                            try { const json = JSON.parse(text); msg = json.message || JSON.stringify(json); } catch (e) {}
                            alert('Xatolik: ' + msg);
                        }
                    } catch (e) { console.error(e); alert('Xatolik sodir bo\'ldi'); }
                }
            }
        };
    </script>
@endpush
