@extends('layouts.app', ['title' => 'Bandlik boshqaruvi'])

@push('head')
    <style>
        .page-card{
            background:#ffffff;
            border:1px solid #e5e7eb;
            box-shadow:0 10px 25px rgba(15,23,42,.08);
        }

        .form-input{
            width:100%;
            background:#ffffff;
            border:1px solid #d1d5db;
            color:#111827;
            transition:.2s;
        }

        .form-input:focus{
            outline:none;
            border-color:#4f46e5;
            box-shadow:0 0 0 4px rgba(79,70,229,.12);
        }

        .dark .page-card{
            background:#111827;
            border-color:#1f2937;
        }

        .dark .form-input{
            background:#1f2937;
            border-color:#374151;
            color:#ffffff;
        }

        .action-btn{
            transition:.2s;
        }

        .action-btn:hover{
            transform:translateY(-1px);
        }
    </style>
@endpush

@section('content')

    <div class="grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">

        <section class="page-card rounded-3xl p-6">

            <h1 class="text-2xl font-black text-slate-900 dark:text-white">
                Admin orqali band qilish
            </h1>

            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Telefon orqali zaynet qilingan mijoz uchun joyni shu yerdan band qiling.
            </p>

            <form method="POST"
                  action="{{ route('admin.reservations.store') }}"
                  class="mt-6 space-y-4">

                @csrf

                <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                    Kompyuter
                </span>

                    <select
                        name="computer_id"
                        required
                        class="form-input mt-2 rounded-2xl px-4 py-3">

                        @foreach($computers as $computer)
                            <option value="{{ $computer->id }}">
                                {{ $computer->label }}
                                —
                                {{ $computer->desk->name }}
                                —
                                {{ number_format($computer->hourly_rate,0,'.',' ') }}
                                so'm/soat
                            </option>
                        @endforeach

                    </select>
                </label>

                <div class="grid gap-4 md:grid-cols-2">

                    <label class="block">
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                        Boshlanish
                    </span>

                        <input
                            type="datetime-local"
                            name="starts_at"
                            value="{{ now()->format('Y-m-d\TH:00') }}"
                            class="form-input mt-2 rounded-2xl px-4 py-3">
                    </label>

                    <label class="block">
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                        Tugash
                    </span>

                        <input
                            type="datetime-local"
                            name="ends_at"
                            value="{{ now()->addHour()->format('Y-m-d\TH:00') }}"
                            class="form-input mt-2 rounded-2xl px-4 py-3">
                    </label>

                </div>

                <div class="grid gap-4 md:grid-cols-2">

                    <label class="block">
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                        Mijoz ismi
                    </span>

                        <input
                            name="customer_name"
                            class="form-input mt-2 rounded-2xl px-4 py-3">
                    </label>

                    <label class="block">
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                        Telefon
                    </span>

                        <input
                            name="customer_phone"
                            class="form-input mt-2 rounded-2xl px-4 py-3">
                    </label>

                </div>

                <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                    To'lov turi
                </span>

                    <select
                        name="payment_method"
                        class="form-input mt-2 rounded-2xl px-4 py-3">

                        <option value="cash">Naqd</option>
                        <option value="card">Terminal/karta</option>
                        <option value="click">Click</option>
                        <option value="payme">Payme</option>
                        <option value="card_transfer">Karta transfer</option>

                    </select>
                </label>

                <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                    Admin izohi
                </span>

                    <textarea
                        rows="3"
                        name="admin_note"
                        class="form-input mt-2 rounded-2xl px-4 py-3"></textarea>
                </label>

                <button
                    class="action-btn w-full rounded-2xl bg-indigo-600 px-6 py-4 font-black text-white hover:bg-indigo-700">
                    Band qilish
                </button>

            </form>

        </section>

        <section class="page-card rounded-3xl p-6">

            <h2 class="text-xl font-black text-slate-900 dark:text-white">
                Mijozlardan kelgan so'rovlar
            </h2>

            <div class="mt-5 overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-700">

                <table class="w-full text-sm">

                    <thead class="bg-slate-100 text-left text-xs uppercase text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3">PC</th>
                        <th class="px-4 py-3">Mijoz</th>
                        <th class="px-4 py-3">Vaqt</th>
                        <th class="px-4 py-3">Narx</th>
                        <th class="px-4 py-3">Amal</th>
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">

                    @forelse($pendingReservations as $reservation)

                        <tr class="bg-white hover:bg-slate-50 dark:bg-slate-900 dark:hover:bg-slate-800">

                            <td class="px-4 py-4 font-black text-slate-900 dark:text-white">
                                {{ $reservation->computer->label }}
                            </td>

                            <td class="px-4 py-4 text-slate-700 dark:text-slate-300">
                                <div class="font-bold">
                                    {{ $reservation->customer_name }}
                                </div>

                                @if($reservation->customer_phone)
                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ $reservation->customer_phone }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-slate-700 dark:text-slate-300">
                                {{ $reservation->starts_at->format('d.m H:i') }}
                            </td>

                            <td class="px-4 py-4 font-bold text-slate-900 dark:text-white">
                                {{ number_format($reservation->price,0,'.',' ') }}
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-2">

                                    <form method="POST" action="{{ route('admin.reservations.approve', $reservation) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button class="action-btn rounded-xl bg-emerald-600 px-3 py-2 text-xs font-black text-white hover:bg-emerald-700">
                                            Tasdiqlash
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button class="action-btn rounded-xl bg-rose-600 px-3 py-2 text-xs font-black text-white hover:bg-rose-700">
                                            Bekor
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500 dark:text-slate-400">
                                So'rovlar yo'q
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </div>

@endsection
