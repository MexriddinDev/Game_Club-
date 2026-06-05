@extends('layouts.app', ['title' => 'Admin dashboard'])

@push('head')
    <style>
        .glass-card{
            background: rgba(255,255,255,0.025);
            border:1px solid rgba(255,255,255,.08);
            transition:.3s ease;
        }

        .glass-card:hover{
            background: rgba(255,255,255,.045);
            border-color:rgba(99,102,241,.35);
            transform:translateY(-2px);
        }

        .glass-inner{
            background:rgba(255,255,255,.03);
            border:1px solid rgba(255,255,255,.06);
            transition:.3s;
        }

        .glass-inner:hover{
            background:rgba(255,255,255,.05);
        }

        .action-btn{
            transition:.3s;
        }

        .action-btn:hover{
            transform:translateY(-1px);
        }

        .dark .glass-card{
            background:rgba(0,0,0,.15);
            border-color:rgba(255,255,255,.05);
        }

        .dark .glass-inner{
            background:rgba(0,0,0,.18);
            border-color:rgba(255,255,255,.04);
        }
    </style>
@endpush


@section('content')

    <div class="mb-6 grid gap-4 md:grid-cols-3">

        <div class="glass-card rounded-3xl p-6">
            <div class="text-sm font-bold text-slate-400">
                Bugungi computer daromadi
            </div>

            <div class="mt-3 text-4xl font-black text-white">
                {{ number_format($todayComputerRevenue,0,'.',' ') }}
                so'm
            </div>
        </div>


        <div class="glass-card rounded-3xl p-6">
            <div class="text-sm font-bold text-slate-400">
                Bugungi bar savdosi
            </div>

            <div class="mt-3 text-4xl font-black text-white">
                {{ number_format($todayBarRevenue,0,'.',' ') }}
                so'm
            </div>
        </div>


        <div class="glass-card rounded-3xl p-6">
            <div class="text-sm font-bold text-slate-400">
                Kutilayotgan so'rovlar
            </div>

            <div class="mt-3 text-4xl font-black text-white">
                {{ $pendingCount }}
            </div>
        </div>

    </div>



    <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">

        <section>

            <div class="mb-4 flex items-center justify-between">

                <h1 class="text-2xl font-black text-white">
                    Hozirgi xona holati
                </h1>

                <a href="{{ route('admin.reservations.index') }}"
                   class="action-btn rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-black text-white">

                    Bandlikni boshqarish

                </a>

            </div>

            @include('partials.computer-map',[
                'desks'=>$desks,
                'busyMap'=>$busyMap,
                'upcomingByComputer'=>$upcomingByComputer,
                'selectable'=>false,
            ])

        </section>



        <aside class="space-y-6">


            <div class="glass-card rounded-3xl p-6">

                <h2 class="text-xl font-black text-white">
                    Yangi so'rovlar
                </h2>

                <div class="mt-5 space-y-3">

                    @forelse($pendingReservations as $reservation)

                        <div class="glass-inner rounded-2xl p-4">

                            <div class="font-black text-white">

                                {{ $reservation->computer->label }}
                                —
                                {{ $reservation->customer_name }}

                            </div>

                            <div class="mt-1 text-sm text-slate-400">

                                {{ $reservation->starts_at->format('d.m.Y H:i') }}
                                -
                                {{ $reservation->ends_at->format('H:i') }}

                            </div>


                            <div class="mt-4 flex gap-2">

                                <form method="POST"
                                      action="{{ route('admin.reservations.approve',$reservation) }}">

                                    @csrf
                                    @method('PATCH')

                                    <button
                                        class="action-btn rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white">

                                        Tasdiqlash

                                    </button>

                                </form>



                                <form method="POST"
                                      action="{{ route('admin.reservations.cancel',$reservation) }}">

                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="reason"
                                        value="Admin bekor qildi">

                                    <button
                                        class="action-btn rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white">

                                        Bekor

                                    </button>

                                </form>

                            </div>

                        </div>

                    @empty

                        <p class="text-sm text-slate-400">

                            Kutilayotgan so'rov yo'q

                        </p>

                    @endforelse

                </div>

            </div>





            <div class="glass-card rounded-3xl p-6">

                <h2 class="text-xl font-black text-white">

                    Faol / yaqin bandliklar

                </h2>


                <div class="mt-5 space-y-3">

                    @forelse($activeReservations as $reservation)

                        <div class="glass-inner rounded-2xl p-4">

                            <div class="font-black text-white">

                                {{ $reservation->computer->label }}
                                —
                                {{ $reservation->customer_name }}

                            </div>

                            <div class="mt-1 text-sm text-slate-400">

                                {{ $reservation->starts_at->format('d.m.Y H:i') }}
                                -
                                {{ $reservation->ends_at->format('H:i') }}

                            </div>

                        </div>

                    @empty

                        <p class="text-sm text-slate-400">

                            Faol bandlik yo'q

                        </p>

                    @endforelse

                </div>

            </div>

        </aside>

    </div>

@endsection
