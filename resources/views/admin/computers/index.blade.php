@extends('layouts.app', ['title' => 'Kompyuterlar'])

@section('content')

    {{--
        Design notes:
        - Every status (open / busy / closed), the opened_at timestamp and the
          running total come straight from $computers, already computed by the
          controller from the database. Blade only renders them — there is no
          client-side "openIds/busyIds" state to fall out of sync.
        - Alpine is used ONLY for: the sell/open/close modal, product search,
          and the live elapsed-time ticker (which is purely cosmetic and is
          re-anchored to the real `opened_at` from the DB every time the page
          loads or the modal closes).
        - Closing the modal always reloads the page. This guarantees the grid
          is rebuilt from the database on every interaction — the single
          change that permanently fixes the "green becomes red after refresh"
          bug, because there is no longer a second source of truth to drift.
    --}}
    <style>
        :root {
            --pc-bg: #0b1020;
            --pc-panel: #121a30;
            --pc-panel-2: #17203a;
            --pc-border: #232d4a;
        }

        .pc-page { background: radial-gradient(1200px 600px at 10% -10%, #1b2547 0%, var(--pc-bg) 60%); min-height: 100%; }

        .pc-card {
            position: relative;
            display: flex;
            min-height: 200px;
            width: 100%;
            cursor: pointer;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            border-radius: 1.25rem;
            border: 1px solid var(--pc-border);
            padding: 1.1rem;
            color: #fff;
            background: linear-gradient(160deg, var(--pc-panel-2) 0%, var(--pc-panel) 100%);
            box-shadow: 0 1px 2px rgba(0,0,0,0.25);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .pc-card:hover { transform: translateY(-3px); box-shadow: 0 16px 32px rgba(0,0,0,.45); }

        .pc-card.pc-open   { border-color: #34d399; box-shadow: 0 0 0 1px rgba(52,211,153,.25), 0 12px 28px rgba(16,185,129,.18); }
        .pc-card.pc-busy   { border-color: #fbbf24; box-shadow: 0 0 0 1px rgba(251,191,36,.25), 0 12px 28px rgba(245,158,11,.15); }
        .pc-card.pc-closed { border-color: #334155; }

        .pc-card.pc-open::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(240px 120px at 100% 0%, rgba(52,211,153,.16), transparent 60%);
            pointer-events: none;
        }

        .pc-status-badge { display: inline-flex; align-items: center; gap: .4rem; border-radius: 9999px; background: rgba(0,0,0,.35); padding: .3rem .7rem; }
        .pc-dot { height: .4rem; width: .4rem; border-radius: 9999px; box-shadow: 0 0 6px currentColor; }
        .pc-dot-open   { background: #34d399; color: #34d399; }
        .pc-dot-busy   { background: #fbbf24; color: #fbbf24; }
        .pc-dot-closed { background: #64748b; color: #64748b; }
        .pc-status-text { font-size: .72rem; font-weight: 800; letter-spacing: .02em; }
        .pc-text-open   { color: #34d399; }
        .pc-text-busy   { color: #fbbf24; }
        .pc-text-closed { color: #94a3b8; }

        .pc-reservation-badge {
            display: inline-flex; align-items: center; gap: .3rem;
            border-radius: .5rem; background: rgba(251,191,36,.12); border: 1px solid rgba(251,191,36,.35);
            color: #fcd34d; font-size: .65rem; font-weight: 700; padding: .15rem .5rem;
        }

        .pc-number { font-size: 2.4rem; font-weight: 900; line-height: 1; letter-spacing: -.02em; }
        .pc-timer  { font-variant-numeric: tabular-nums; font-weight: 800; }

        .pc-sidebar-item { border-radius: 1rem; border: 1px solid #1f2a48; background: linear-gradient(160deg, #131b33, #101830); }
        .pc-scroll::-webkit-scrollbar { width: 6px; }
        .pc-scroll::-webkit-scrollbar-thumb { background: #263353; border-radius: 999px; }

        .pc-modal-overlay { backdrop-filter: blur(4px); }
    </style>

    <div x-data="computerModal()" class="pc-page w-full max-w-none px-4 sm:px-6 lg:px-8 py-6">

        <div class="mb-5 flex items-center justify-between">
            <h1 class="text-xl md:text-2xl font-black text-white">Kompyuterlar</h1>
            <div class="flex items-center gap-4 text-xs font-bold text-slate-400">
                <span class="flex items-center gap-1.5"><span class="pc-dot pc-dot-open"></span> Ochiq</span>
                <span class="flex items-center gap-1.5"><span class="pc-dot pc-dot-busy"></span> Band</span>
                <span class="flex items-center gap-1.5"><span class="pc-dot pc-dot-closed"></span> Yopiq</span>
            </div>
        </div>

        <div class="flex flex-col xl:flex-row gap-5 w-full">

            {{-- main column: computer grid --}}
            <div class="flex-1 min-w-0">
                <div class="grid gap-4 grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
                    @foreach($computers as $computer)
                        <div class="pc-card pc-{{ $computer->status }}"
                             @click="open({{ $computer->id }}, @js($computer->label), '{{ $computer->status }}', @js(optional($computer->opened_at)->toIso8601String()))">

                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white/90" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2" stroke-width="1.5" />
                                                <path d="M8 21h8" stroke-width="1.5" />
                                                <path d="M12 17v4" stroke-width="1.5" />
                                            </svg>
                                        </div>
                                        <div class="min-w-0 truncate text-xs text-slate-400">{{ $computer->label }}</div>
                                    </div>
                                </div>

                                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                    <div class="pc-status-badge">
                                        <span class="pc-dot pc-dot-{{ $computer->status }}"></span>
                                        <span class="pc-status-text pc-text-{{ $computer->status }}">
                                            {{ match($computer->status) { 'open' => 'Ochiq', 'busy' => 'Band', default => 'Yopiq' } }}
                                        </span>
                                    </div>

                                    @if($computer->reservation_status === 'upcoming' && $computer->reservation_starts_at)
                                        <span class="pc-reservation-badge">⏰ {{ $computer->reservation_starts_at->format('H:i') }}dan</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center justify-center w-full h-full py-2">
                                <div class="pc-number text-white">{{ $computer->number }}</div>
                            </div>

                            <div class="border-t border-white/10 pt-2 space-y-1">
                                @if($computer->status === 'open')
                                    <div class="flex items-center justify-between text-[11px] text-white/60">
                                        <span>Ochilgan: {{ $computer->opened_at->format('H:i') }}</span>
                                        <span class="pc-timer text-emerald-400"
                                              x-data="pcTimer(@js($computer->opened_at->toIso8601String()))" x-init="start()" x-text="elapsed"></span>
                                    </div>
                                @endif
                                <div class="flex items-center justify-between gap-2 text-[11px] leading-tight">
                                    <span class="font-bold text-amber-300">Mahsulot:</span>
                                    <span class="font-black text-amber-100">{{ number_format($computer->product_total, 0, '.', ' ') }} so'm</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 text-[11px] leading-tight">
                                    <span class="font-bold text-blue-300">Vaqt:</span>
                                    <span class="font-black text-blue-100">{{ number_format($computer->live_time_charge ?? 0, 0, '.', ' ') }} so'm</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 text-[11px] leading-tight">
                                    <span class="font-bold text-emerald-300">Jami:</span>
                                    <span class="font-black text-emerald-100">{{ number_format($computer->product_total, 0, '.', ' ') }} so'm</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- right column: closed sessions summary (today only) --}}
            <div class="w-full shrink-0 xl:w-80">
                <div class="xl:sticky xl:top-6">
                    <h3 class="mb-3 text-base font-black text-white">Bugun yopilgan kompyuterlar</h3>
                    <div class="max-h-[80vh] space-y-2 overflow-y-auto pr-1 pc-scroll">
                        @forelse($recentClosed as $s)
                            <div x-data="{ open: false }" class="pc-sidebar-item p-3">
                                <div class="flex cursor-pointer items-start justify-between gap-3" @click="open = !open">
                                    <div class="min-w-0">
                                        <div class="truncate text-sm font-bold text-white">Kompyuter #{{ $s->computer->number }} {{ $s->computer->label }}</div>
                                        <div class="text-[11px] text-slate-400">Ochilgan: {{ $s->opened_at?->copy()->addHours(5)->format('Y-m-d H:i:s') }}</div>
                                        <div class="text-[11px] text-slate-400">Yopilgan: {{ $s->closed_at?->copy()->addHours(5)->format('Y-m-d H:i:s') }}</div>
                                    </div>
                                    <div class="shrink-0 text-right text-sm font-black text-white">{{ number_format($s->total ?? 0, 0, '.', ' ') }} so'm</div>
                                </div>
                                <div class="mt-2 flex items-center justify-between">
                                    @if(auth()->user()?->isSuperAdmin())
                                        <div class="text-xs text-emerald-400">Foyda: {{ number_format($s->profit ?? 0, 0, '.', ' ') }} so'm</div>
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
                                            <div class="shrink-0 font-bold text-white">{{ number_format($item->line_total ?? 0, 0, '.', ' ') }} so'm</div>
                                        </div>
                                    @empty
                                        <div class="text-xs text-slate-500">Hech qanday mahsulot sotilmagan.</div>
                                    @endforelse
                                </div>
                            </div>
                        @empty
                            <div class="text-sm text-slate-500">Bugun hali hech qanday kompyuter yopilmagan.</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>

        {{-- modal --}}
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/70 pc-modal-overlay" @click="close()"></div>

            <div class="relative z-10 flex max-h-[90vh] w-full max-w-5xl flex-col overflow-hidden rounded-2xl border border-white/10 bg-slate-900 text-white shadow-2xl">

                <div class="flex items-start justify-between gap-4 border-b border-white/10 p-5">
                    <div class="min-w-0">
                        <h2 class="truncate text-lg font-black">Kompyuter — <span x-text="computerLabel"></span></h2>
                        <div class="text-sm text-slate-400" x-show="openedAtLabel" x-text="openedAtLabel"></div>

                        <template x-if="closedSummary">
                            <div class="mt-3 max-w-md rounded-xl bg-slate-800 p-3 text-sm">
                                <div class="font-bold text-white">Sotuvlar hisoboti</div>
                                <div class="text-slate-300" x-text="'Ochilgan: ' + closedSummary.opened_at"></div>
                                <div class="text-slate-300" x-text="'Yopilgan: ' + closedSummary.closed_at"></div>
                                <div class="text-slate-300" x-text="'Davomiyligi: ' + Math.round(closedSummary.duration_seconds / 60) + ' daqiqa'"></div>
                                <div class="mt-2 font-black text-emerald-400" x-text="'Jami: ' + formatPrice(closedSummary.total)"></div>
                            </div>
                        </template>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <button x-show="!isOpen && !closedSummary" @click="openComputer()" class="rounded-xl bg-emerald-600 px-3 py-1.5 font-black text-white hover:bg-emerald-500">Ochish</button>
                        <button x-show="isOpen && !closedSummary" @click="closeComputer()" class="rounded-xl bg-rose-600 px-3 py-1.5 font-black text-white hover:bg-rose-500">Yopish</button>
                        <button class="rounded-xl bg-slate-700 px-3 py-1.5 font-black text-white hover:bg-slate-600" @click="close()">X</button>
                    </div>
                </div>

                <div class="grid flex-1 grid-cols-1 gap-6 overflow-y-auto p-5 md:grid-cols-2 pc-scroll">
                    <div class="min-w-0">
                        <label class="mb-3 block">
                            <input type="text" x-model="search" placeholder="Mahsulotni qidiring..."
                                   class="w-full rounded-2xl border border-white/10 bg-slate-800 px-3 py-2 text-white placeholder:text-slate-500">
                        </label>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            <template x-for="product in displayedProducts()" :key="product.id">
                                <div class="flex flex-col rounded-2xl border border-white/10 bg-slate-800 p-3">
                                    <div class="mb-2 flex h-24 w-full items-center justify-center overflow-hidden rounded-md bg-slate-100">
                                        <img :src="product.image_url" onerror="this.onerror=null;this.src='/images/placeholder.png'" class="h-full w-full object-cover" alt="">
                                    </div>
                                    <div class="truncate font-black" x-text="product.name"></div>
                                    <div class="text-xs text-slate-400">Qoldiq: <span x-text="product.stock_quantity"></span></div>
                                    <div class="mt-auto text-right font-black"><span x-text="formatPrice(product.sale_price)"></span></div>
                                    <input type="number" min="0" x-model.number="quantities[product.id]" placeholder="0"
                                           class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-900 px-3 py-2 text-white">
                                </div>
                            </template>
                        </div>

                        <div class="mt-2">
                            <template x-if="!search && productsList.length > 6">
                                <button @click="showMore = !showMore" class="text-sm font-bold text-emerald-400 hover:text-emerald-300">
                                    <span x-text="showMore ? 'Kamroq mahsulot' : 'Ko\'proq mahsulot'"></span>
                                </button>
                            </template>
                        </div>

                        <div class="mt-4 flex items-center gap-3 border-t border-white/10 pt-4">
                            <div class="flex-1 text-right font-black">Jami: <span x-text="formatPrice(sessionTotal)"></span></div>
                            <button @click.prevent="sellSelected()" class="shrink-0 rounded-2xl bg-emerald-600 px-4 py-2 font-black text-white hover:bg-emerald-500">
                                Mahsulot qo'shish
                            </button>
                        </div>
                    </div>

                    <div class="min-w-0">
                        <h3 class="mb-2 font-black">Sotilgan mahsulotlar</h3>
                        <div class="max-h-[60vh] space-y-3 overflow-y-auto pr-1 pc-scroll md:max-h-none">
                            <template x-for="item in sessionItems" :key="item.id">
                                <div class="flex items-center justify-between gap-3 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 p-3">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-md bg-white">
                                            <img :src="item.image_url" onerror="this.onerror=null;this.src='/images/placeholder.png'" class="h-full w-full object-cover" alt="">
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

@push('scripts')
    <script>
        // Purely cosmetic ticker. It is always re-anchored to the real
        // `opened_at` timestamp coming from the database, so it can never
        // drift into showing a wrong status — it only shows elapsed time
        // for a card the server has already told us is open. This is
        // timezone-agnostic (raw epoch millisecond diff), so it needs no fix.
        window.pcTimer = function (openedAtIso) {
            return {
                elapsed: '00:00',
                _timer: null,
                start() {
                    const openedAt = new Date(openedAtIso).getTime();
                    const tick = () => {
                        const diff = Math.max(0, Math.floor((Date.now() - openedAt) / 1000));
                        const h = String(Math.floor(diff / 3600)).padStart(2, '0');
                        const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
                        const s = String(diff % 60).padStart(2, '0');
                        this.elapsed = h === '00' ? `${m}:${s}` : `${h}:${m}:${s}`;
                    };
                    tick();
                    this._timer = setInterval(tick, 1000);
                },
            };
        };

        // Modal + AJAX only. No card-status state lives here — the grid is
        // rendered entirely by the server and is refreshed by reloading the
        // page whenever the modal closes.
        window.computerModal = function () {
            return {
                showModal: false,
                computerId: null,
                computerLabel: '',
                isOpen: false,
                openedAtLabel: '',
                closedSummary: null,

                productsLoaded: false,
                productsList: [],
                quantities: {},
                sessionItems: [],
                sessionTotal: 0,
                search: '',
                showMore: false,

                formatPrice(value) {
                    return new Intl.NumberFormat('uz-UZ').format(value || 0) + ' so`m';
                },

                // Always display client-side dates in Asia/Tashkent, regardless
                // of the browser/OS system timezone. Without this, toLocaleString()
                // falls back to the machine's local timezone, which is what caused
                // times to appear shifted (e.g. 5 hours behind) on some setups.
                formatLocalDateTime(isoOrDateString) {
                    return new Date(isoOrDateString).toLocaleString('uz-UZ', { timeZone: 'Asia/Tashkent' });
                },

                displayedProducts() {
                    const q = (this.search || '').toLowerCase().trim();
                    if (q.length > 0) {
                        return this.productsList.filter(p => (p.name || '').toLowerCase().includes(q)).slice(0, 100);
                    }
                    return this.showMore ? this.productsList.slice(0, 1000) : this.productsList.slice(0, 6);
                },

                async open(id, label, status, openedAtIso) {
                    this.computerId = id;
                    this.computerLabel = label;
                    this.isOpen = status === 'open';
                    this.openedAtLabel = openedAtIso ? ('Ochilgan: ' + this.formatLocalDateTime(openedAtIso)) : '';
                    this.closedSummary = null;
                    this.quantities = {};
                    this.sessionItems = [];
                    this.sessionTotal = 0;

                    if (! this.productsLoaded) await this.loadProducts();
                    if (this.isOpen) await this.loadSession();

                    this.showModal = true;
                },

                close() {
                    // Reloading is what guarantees the grid behind the modal
                    // always reflects the database, not whatever this modal
                    // instance happened to compute locally.
                    window.location.reload();
                },

                async loadProducts() {
                    try {
                        const res = await fetch('/admin/computers/products', { headers: { Accept: 'application/json' } });
                        this.productsList = await res.json();
                        this.productsLoaded = true;
                    } catch (e) {
                        console.error(e);
                        this.productsList = [];
                    }
                },

                async loadSession() {
                    if (! this.computerId) return;
                    try {
                        const res = await fetch(`/admin/computers/${this.computerId}/session`, { headers: { Accept: 'application/json' } });
                        const data = await res.json();
                        this.sessionItems = data.items || [];
                        this.sessionTotal = data.total || 0;
                        this.isOpen = !! data.opened_at;
                        if (data.opened_at) {
                            this.openedAtLabel = 'Ochilgan: ' + this.formatLocalDateTime(data.opened_at);
                        }
                    } catch (e) {
                        console.error(e);
                    }
                },

                async openComputer() {
                    if (! this.computerId) return;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const res = await fetch(`/admin/computers/${this.computerId}/open`, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        });

                        if (res.ok) {
                            const data = await res.json();
                            this.isOpen = true;
                            this.openedAtLabel = 'Ochilgan: ' + this.formatLocalDateTime(data.opened_at);
                            await this.loadSession();
                        } else {
                            alert('Ochishda xatolik: ' + (await this.errorMessage(res)));
                        }
                    } catch (e) {
                        console.error(e);
                        alert('Ochishda xatolik');
                    }
                },

                async closeComputer() {
                    if (! this.computerId) return;
                    if (! confirm('Haqiqatan ham kompyuterni yopmoqchimisiz?')) return;

                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const res = await fetch(`/admin/computers/${this.computerId}/close`, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        });

                        if (res.ok) {
                            const data = await res.json();
                            this.isOpen = false;
                            this.closedSummary = data.summary;
                            this.sessionItems = data.summary.items;
                            this.sessionTotal = data.summary.total;
                        } else {
                            alert('Yopishda xatolik: ' + (await this.errorMessage(res)));
                        }
                    } catch (e) {
                        console.error(e);
                        alert('Yopishda xatolik');
                    }
                },

                async sellSelected() {
                    if (! this.computerId) return alert('Avval kompyuterni tanlang');

                    const form = new URLSearchParams();
                    for (const [productId, qty] of Object.entries(this.quantities)) {
                        const quantity = Number(qty || 0);
                        if (quantity > 0) form.append(`quantities[${productId}]`, quantity);
                    }
                    if ([...form.keys()].length === 0) return alert('Kamida bitta mahsulot tanlang');

                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const res = await fetch(`/admin/computers/${this.computerId}/sell`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': token,
                                Accept: 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: form.toString(),
                        });

                        if (res.ok) {
                            await this.loadProducts();
                            await this.loadSession();
                            this.quantities = {};
                        } else {
                            alert('Xatolik: ' + (await this.errorMessage(res)));
                        }
                    } catch (e) {
                        console.error(e);
                        alert("Xatolik sodir bo'ldi");
                    }
                },

                async errorMessage(res) {
                    const text = await res.text();
                    try {
                        const json = JSON.parse(text);
                        return json.message || JSON.stringify(json);
                    } catch (e) {
                        return text;
                    }
                },
            };
        };
    </script>
@endpush
