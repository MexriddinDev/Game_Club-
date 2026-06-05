@php
    $busy = $busyMap[$computer->id] ?? null;
    $futureReservations = $upcomingByComputer->get($computer->id, collect());
    $isBusy = (bool) $busy;
    $selectable = $selectable ?? true;

    $tooltip = $isBusy
        ? 'Band: '.$busy->starts_at->format('d.m.Y H:i').' - '.$busy->ends_at->format('d.m.Y H:i').' — '.$busy->customer_name
        : 'Bo\'sh. Tanlangan vaqtda band emas.';
@endphp

<div class="group relative">
    <button
        type="button"
        data-seat-button="true"
        data-id="{{ $computer->id }}"
        data-label="{{ $computer->label }}"
        data-desk="{{ $computer->desk->code }}"
        data-busy="{{ $isBusy ? 'true' : 'false' }}"
        @if($selectable)
            onclick="selectComputer({{ $computer->id }}, '{{ $computer->label }}', {{ $isBusy ? 'true' : 'false' }}, '{{ $computer->desk->code }}')"
        @endif
        class="flex h-20 w-full flex-col items-center justify-center rounded-2xl border text-xs font-black shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg
            {{ $isBusy
                ? 'cursor-not-allowed border-rose-700 bg-rose-600 text-white shadow-rose-600/20'
                : 'border-emerald-700 bg-emerald-600 text-white shadow-emerald-600/20'
            }}"
        title="{{ $tooltip }}">

        <span class="text-2xl">💻</span>
        <span>{{ $computer->label }}</span>
        <span class="text-[10px] opacity-95">
            {{ $isBusy ? 'Band' : 'Bo\'sh' }}
        </span>
    </button>

    <div class="pointer-events-none absolute left-1/2 top-full z-30 mt-2 hidden w-72 -translate-x-1/2 rounded-2xl border border-slate-200 bg-white p-3 text-left text-xs shadow-2xl group-hover:block dark:border-slate-700 dark:bg-slate-900">
        <div class="mb-2 font-black text-slate-900 dark:text-white">
            {{ $computer->label }} — {{ $isBusy ? 'Band' : 'Bo\'sh' }}
        </div>

        <div class="text-slate-600 dark:text-slate-300">
            {{ $tooltip }}
        </div>

        @if($futureReservations->count())
            <div class="mt-2 border-t border-slate-200 pt-2 dark:border-slate-700">
                <div class="mb-1 font-bold text-slate-900 dark:text-white">
                    Yaqin bandliklar:
                </div>

                @foreach($futureReservations->take(3) as $reservation)
                    <div class="text-slate-600 dark:text-slate-300">
                        {{ $reservation->starts_at->format('d.m H:i') }} - {{ $reservation->ends_at->format('H:i') }}
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
