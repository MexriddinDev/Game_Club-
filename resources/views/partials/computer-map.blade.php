@props([
    'desks',
    'busyMap' => [],
    'upcomingByComputer' => collect(),
    'selectable' => false,
])

@php
    $allComputers = $desks
        ->flatMap(fn ($desk) => $desk->computers)
        ->sortBy('number')
        ->values();

    $leftComputers = $allComputers->slice(0, 5);
    $topComputers = $allComputers->slice(5, 5);
    $rightComputers = $allComputers->slice(10, 10);
@endphp

<div class="rounded-3xl border border-slate-200 bg-white p-3 shadow-xl dark:border-slate-700 dark:bg-slate-900 sm:p-5">

    <div class="mb-4 flex items-center justify-between border-b border-slate-200 pb-4 dark:border-slate-700">
        <div>
            <h2 class="text-xl font-black text-slate-900 dark:text-white">
                Kompyuter xaritasi
            </h2>

            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                Bo‘sh kompyuterlar yashil, band kompyuterlar qizil rangda ko‘rsatiladi.
            </p>
        </div>
    </div>

    <div class="relative mx-auto h-[1120px] w-full max-w-[980px] overflow-visible rounded-[34px] border-2 border-slate-300 bg-slate-100 p-2 dark:border-slate-700 dark:bg-slate-800 sm:p-5 lg:h-[1100px]">

        <div class="absolute left-[18%] right-[18%] top-4 lg:left-[165px] lg:right-[165px] lg:top-5">
            <div class="grid grid-cols-5 gap-1 sm:gap-2">
                @foreach($topComputers as $computer)
                    @include('partials.computer-seat', [
                        'computer' => $computer,
                        'busyMap' => $busyMap,
                        'upcomingByComputer' => $upcomingByComputer,
                        'selectable' => $selectable,
                    ])
                @endforeach
            </div>
        </div>

        <div class="absolute left-0 top-[150px] w-[92px] sm:left-4 sm:w-[120px] lg:left-8 lg:top-[160px] lg:w-[140px]">
            <div class="grid grid-cols-1 gap-2">
                @foreach($leftComputers as $computer)
                    @include('partials.computer-seat', [
                        'computer' => $computer,
                        'busyMap' => $busyMap,
                        'upcomingByComputer' => $upcomingByComputer,
                        'selectable' => $selectable,
                    ])
                @endforeach
            </div>
        </div>

        <div class="absolute right-0 top-[120px] w-[92px] sm:right-4 sm:w-[120px] lg:right-8 lg:top-[100px] lg:w-[140px]">
            <div class="grid grid-cols-1 gap-2">
                @foreach($rightComputers as $computer)
                    @include('partials.computer-seat', [
                        'computer' => $computer,
                        'busyMap' => $busyMap,
                        'upcomingByComputer' => $upcomingByComputer,
                        'selectable' => $selectable,
                    ])
                @endforeach
            </div>
        </div>

        <div class="absolute bottom-[120px] left-[26%] right-[26%] top-[150px] flex items-center justify-center rounded-3xl border-2 border-dashed border-slate-300 bg-white text-center text-sm font-bold text-slate-400 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-500">
            O‘rta hudud
        </div>

    </div>
</div>
