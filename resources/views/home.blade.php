@extends('layouts.app', ['title' => $salonName.' - Kompyuter band qilish'])

@push('head')
    <style>
        .glass-input{
            background:rgba(0,0,0,.18);
            backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,.08);
            color:white;
            transition:all .3s ease;
        }

        .glass-input::placeholder{
            color:rgba(255,255,255,.45);
        }

        .glass-input:hover{
            background:rgba(0,0,0,.28);
            border-color:rgba(99,102,241,.5);
        }

        .glass-input:focus{
            outline:none;
            background:rgba(0,0,0,.35);
            border-color:#6366f1;
            box-shadow:
                0 0 0 4px rgba(99,102,241,.2),
                0 0 30px rgba(99,102,241,.3);
        }

        .glass-button{
            background:rgba(99,102,241,.70);
            backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,.08);
            transition:.3s;
        }

        .glass-button:hover{
            transform:translateY(-2px);
            background:rgba(99,102,241,.95);
            box-shadow:0 10px 30px rgba(99,102,241,.4);
        }

        .glass-green{
            background:rgba(16,185,129,.70);
        }

        .glass-green:hover{
            background:rgba(16,185,129,.95);
            box-shadow:0 10px 30px rgba(16,185,129,.4);
        }

        .glass-red{
            background:rgba(244,63,94,.70);
        }

        .glass-red:hover{
            background:rgba(244,63,94,.95);
        }

        .instagram-float{
            position:fixed;
            left:16px;
            bottom:18px;
            z-index:60;
            width:58px;
            height:58px;
            border-radius:18px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:linear-gradient(135deg,#feda75,#fa7e1e,#d62976,#962fbf,#4f5bd5);
            box-shadow:0 12px 35px rgba(214,41,118,.45);
            transition:.25s ease;
        }

        .instagram-float:hover{
            transform:translateY(-3px) scale(1.05);
            box-shadow:0 16px 45px rgba(214,41,118,.65);
        }

        @media (max-width:640px){
            .instagram-float{
                left:14px;
                bottom:14px;
                width:54px;
                height:54px;
                border-radius:16px;
            }
        }
    </style>
@endpush

@section('content')

    <button
        type="button"
        onclick="openInstagram()"
        class="instagram-float"
        aria-label="Instagram">

        <svg width="30" height="30" viewBox="0 0 24 24" fill="none">
            <rect x="3" y="3" width="18" height="18" rx="5" stroke="white" stroke-width="2"/>
            <circle cx="12" cy="12" r="4" stroke="white" stroke-width="2"/>
            <circle cx="17.5" cy="6.5" r="1.3" fill="white"/>
        </svg>

    </button>

    <section class="grid gap-6 lg:grid-cols-[1.4fr_0.8fr]">
        <div>
            @include('partials.computer-map', [
                'desks' => $desks,
                'busyMap' => $busyMap,
                'upcomingByComputer' => $upcomingByComputer,
                'selectable' => true,
            ])
        </div>

        <aside class="space-y-6">
            <div class="rounded-3xl border border-white/5 bg-white/[0.02] backdrop-blur-[2px] p-5 shadow-2xl">
                <h2 class="text-xl font-black">
                    Band qilish so'rovi
                </h2>

                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    Bitta yoki bir nechta kompyuter tanlang, to'lov chekini yuklang.
                    Admin tasdiqlagandan keyin joy band qilinadi.
                </p>

                <div class="mt-4 rounded-2xl bg-black/[0.20] backdrop-blur-xl border border-white/10 p-4 shadow-[0_8px_32px_rgba(0,0,0,.35)]">
                    <div class="text-xs font-bold uppercase tracking-[0.25em] text-white/60">
                        To'lov kartasi
                    </div>

                    <div class="mt-2 flex items-center justify-between gap-3">
                        <div class="select-all text-2xl font-black tracking-widest text-white drop-shadow-lg">
                            {{ $paymentCard }}
                        </div>

                        <button
                            type="button"
                            onclick="copyText('{{ $paymentCard }}', 'Karta raqam nusxalandi')"
                            class="rounded-xl bg-white/10 px-3 py-2 text-xs font-black text-white border border-white/10 hover:bg-white/20">
                            Copy
                        </button>
                    </div>

                    <div class="mt-3 h-px bg-white/10"></div>

                    <div class="mt-3 flex items-center justify-between gap-3 text-sm text-white/60">
                        <div>
                            Admin telefon:
                            <a
                                class="font-bold text-indigo-300 transition hover:text-cyan-300"
                                href="tel:{{ $salonPhone }}">
                                {{ $salonPhone }}
                            </a>
                        </div>

                        <button
                            type="button"
                            onclick="copyText('{{ $salonPhone }}', 'Telefon raqam nusxalandi')"
                            class="rounded-xl bg-white/10 px-3 py-2 text-xs font-black text-white border border-white/10 hover:bg-white/20">
                            Copy
                        </button>
                    </div>

                    <p class="mt-3 text-xs text-white/45">
                        Tugmani bossangiz karta raqam copy bo'ladi va telefonda ilova ochiladi.
                        Ilovada kartani paste qilib, summani o'zingiz kiriting.
                    </p>
                </div>

                <form method="POST"
                      action="{{ route('reservation.request.store') }}"
                      enctype="multipart/form-data"
                      class="mt-5 space-y-4">

                    @csrf

                    <div class="rounded-2xl bg-black/[0.15] backdrop-blur-xl border border-white/10 p-4">
                        <div class="text-xs font-bold uppercase tracking-[0.25em] text-white/60 text-center">
                            Bron qilish vaqti
                        </div>

                        <div class="mt-4 grid gap-4 md:grid-cols-2">
                            <label class="block">
                                <span class="text-sm font-bold text-white/90">
                                    Boshlanish vaqti
                                </span>

                                <input
                                    type="datetime-local"
                                    name="starts_at"
                                    required
                                    value="{{ $startsAt->format('Y-m-d\TH:i') }}"
                                    class="glass-input mt-1 w-full rounded-2xl px-4 py-3">
                            </label>

                            <label class="block">
                                <span class="text-sm font-bold text-white/90">
                                    Tugash vaqti
                                </span>

                                <input
                                    type="datetime-local"
                                    name="ends_at"
                                    required
                                    value="{{ $endsAt->format('Y-m-d\TH:i') }}"
                                    class="glass-input mt-1 w-full rounded-2xl px-4 py-3">
                            </label>
                        </div>
                    </div>

                    <div id="selectedComputers"></div>

                    <div class="rounded-2xl bg-black/[0.15] backdrop-blur-xl border border-white/10 p-4 text-center">
                        <div class="text-xs font-bold uppercase tracking-[0.25em] text-white/60">
                            Tanlangan kompyuterlar
                        </div>

                        <div id="selected_computer_label"
                             class="mt-2 text-xl font-black text-white">
                            Tanlanmagan
                        </div>

                        <div class="mt-4 flex flex-wrap justify-center gap-2">
                            @foreach($desks as $desk)
                                <button
                                    type="button"
                                    onclick="selectDesk('{{ $desk->code }}')"
                                    class="glass-button rounded-xl px-3 py-2 text-sm font-bold text-white">
                                    {{ $desk->name }} ni tanlash
                                </button>
                            @endforeach

                            <button
                                type="button"
                                onclick="clearSelection()"
                                class="glass-red rounded-xl px-3 py-2 text-sm font-bold text-white">
                                Tozalash
                            </button>
                        </div>
                    </div>

                    @error('computer_ids')
                    <div class="rounded-2xl bg-red-500/15 backdrop-blur-xl border border-red-500/30 p-3 text-red-300">
                        {{ $message }}
                    </div>
                    @enderror

                    <label class="block">
                        <span class="text-sm font-bold text-white/90">
                            Ism
                        </span>

                        <input
                            name="customer_name"
                            value="{{ old('customer_name') }}"
                            required
                            placeholder="Masalan: Ali"
                            class="glass-input mt-1 w-full rounded-2xl px-4 py-3">
                    </label>

                    <label class="block">
                        <span class="text-sm font-bold text-white/90">
                            Telefon
                        </span>

                        <input
                            name="customer_phone"
                            value="{{ old('customer_phone') }}"
                            required
                            placeholder="+998 90 123 45 67"
                            class="glass-input mt-1 w-full rounded-2xl px-4 py-3">
                    </label>

                    <label class="block">
                        <span class="text-sm font-bold text-white/90">
                            To'lov cheki
                        </span>

                        <input
                            type="file"
                            name="receipt"
                            accept=".jpg,.jpeg,.png,.pdf,.webp"
                            class="glass-input mt-1 w-full rounded-2xl px-4 py-3">

                        <span class="mt-2 block text-xs text-white/50">
                            JPG, PNG, WEBP yoki PDF. Maksimum 5MB.
                        </span>
                    </label>

                    <label class="block">
                        <span class="text-sm font-bold text-white/90">
                            Izoh
                        </span>

                        <textarea
                            name="customer_note"
                            rows="3"
                            placeholder="Masalan: 3 ta kompyuter kerak"
                            class="glass-input mt-1 w-full rounded-2xl px-4 py-3">{{ old('customer_note') }}</textarea>
                    </label>

                    <button
                        class="glass-button glass-green w-full rounded-2xl px-6 py-4 font-black text-white">
                        So'rov yuborish
                    </button>
                </form>
            </div>
        </aside>
    </section>
@endsection

@push('scripts')
    <script>
        let selectedComputers = [];

        function openInstagram() {
            const appUrl = 'instagram://user?username=zeus.gameclub';
            const webUrl = 'https://www.instagram.com/zeus.gameclub/';

            window.location.href = appUrl;

            setTimeout(() => {
                window.location.href = webUrl;
            }, 1000);
        }

        function copyText(text, message = 'Nusxalandi') {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(() => {
                    alert(message);
                }).catch(() => {
                    fallbackCopy(text, message);
                });
            } else {
                fallbackCopy(text, message);
            }
        }

        function fallbackCopy(text, message) {
            const input = document.createElement('input');
            input.value = text;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            alert(message);
        }

        function selectComputer(id, label, isBusy, deskCode = null) {
            if (isBusy === true || isBusy === 'true') {
                alert('Bu kompyuter tanlangan vaqtda band.');
                return;
            }

            id = Number(id);

            const exists = selectedComputers.findIndex(item => item.id === id);

            if (exists >= 0) {
                selectedComputers.splice(exists, 1);
            } else {
                selectedComputers.push({
                    id: id,
                    label: label,
                    deskCode: deskCode
                });
            }

            renderSelection();
            updateSeatStyles();
        }

        function selectDesk(deskCode) {
            const buttons = document.querySelectorAll('[data-desk="' + deskCode + '"]');

            buttons.forEach(button => {
                const id = Number(button.dataset.id);
                const label = button.dataset.label;
                const isBusy = button.dataset.busy === 'true';

                if (!isBusy && !selectedComputers.some(item => item.id === id)) {
                    selectedComputers.push({
                        id: id,
                        label: label,
                        deskCode: deskCode
                    });
                }
            });

            renderSelection();
            updateSeatStyles();
        }

        function clearSelection() {
            selectedComputers = [];
            renderSelection();
            updateSeatStyles();
        }

        function renderSelection() {
            const labelBox = document.getElementById('selected_computer_label');
            const hiddenBox = document.getElementById('selectedComputers');

            if (!selectedComputers.length) {
                labelBox.innerText = 'Tanlanmagan';
                hiddenBox.innerHTML = '';
                return;
            }

            labelBox.innerText = selectedComputers.map(item => item.label).join(', ');

            hiddenBox.innerHTML = selectedComputers.map(item => {
                return `<input type="hidden" name="computer_ids[]" value="${item.id}">`;
            }).join('');
        }

        function updateSeatStyles() {
            document.querySelectorAll('[data-seat-button="true"]').forEach(button => {
                const id = Number(button.dataset.id);
                const selected = selectedComputers.some(item => item.id === id);

                if (selected) {
                    button.classList.add('ring-4', 'ring-indigo-400', 'scale-95');
                } else {
                    button.classList.remove('ring-4', 'ring-indigo-400', 'scale-95');
                }
            });
        }
    </script>
@endpush
