<!doctype html>
<html lang="uz" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'CyberClub' }}</title>

    <script>
        tailwind = {
            config: {
                darkMode: 'class'
            }
        };

        if (
            localStorage.theme === 'dark' ||
            (!('theme' in localStorage) &&
                window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>

    <script
        defer
        src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js">
    </script>

    <style>
        body{
            background:#f1f5f9;
            color:#0f172a;
        }

        .dark body{
            background:#0f172a;
            color:#f8fafc;
        }

        .app-shell{
            min-height:100vh;
            background:#f1f5f9;
        }

        .dark .app-shell{
            background:#0f172a;
        }

        .topbar{
            background:#ffffff;
            border-bottom:1px solid #e2e8f0;
            box-shadow:0 1px 3px rgba(15,23,42,.08);
        }

        .dark .topbar{
            background:#111827;
            border-color:#334155;
        }

        .nav-link{
            color:#334155;
            transition:.2s ease;
        }

        .nav-link:hover{
            background:#e0f2fe;
            color:#0369a1;
        }

        .dark .nav-link{
            color:#cbd5e1;
        }

        .dark .nav-link:hover{
            background:#1e293b;
            color:#93c5fd;
        }

        .logo-card{
            background:#ffffff;
            border:1px solid #e2e8f0;
            box-shadow:0 10px 25px rgba(15,23,42,.12);
        }

        .dark .logo-card{
            background:#111827;
            border-color:#334155;
        }

        /* Предотвращает мерцание скрытых элементов Alpine.js при загрузке */
        [x-cloak] {
            display: none !important;
        }
    </style>

    @stack('head')

</head>

<body class="min-h-screen overflow-x-hidden antialiased">
<div class="app-shell">

    {{-- LOGO --}}
    <a
        href="{{ route('home') }}"
        class="fixed left-3 top-3 z-50 rounded-2xl logo-card p-2">

        <img
            src="{{ asset('images/zeus 2.png') }}"
            alt="Zeus Game Club"
            class="h-12 w-auto object-contain sm:h-14 md:h-16">

    </a>

    <header class="sticky top-0 z-40 topbar">

        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 pl-24">

            <div class="font-black text-slate-900 dark:text-white">
                {{ $title ?? 'CyberClub' }}
            </div>

            <nav class="hidden items-center gap-2 text-sm font-bold md:flex">

                <a class="nav-link rounded-xl px-3 py-2" href="{{ route('home') }}">
                    Mijoz sahifasi
                </a>

                @auth
                    <a class="nav-link rounded-xl px-3 py-2" href="{{ route('admin.dashboard') }}">
                        Admin
                    </a>

                    <a class="nav-link rounded-xl px-3 py-2" href="{{ route('admin.reservations.index') }}">
                        Bandlik
                    </a>

                    <a class="nav-link rounded-xl px-3 py-2" href="{{ route('admin.bar.index') }}">
                        Bar
                    </a>

                    <a class="nav-link rounded-xl px-3 py-2" href="{{ route('admin.computers.index') }}">
                        Kompyuterlar
                    </a>
                    <a class="nav-link rounded-xl px-3 py-2" href="{{ route('admin.kassa.index') }}">
                        Kassa
                    </a>

                    <a class="nav-link rounded-xl px-3 py-2" href="{{ route('admin.products.index') }}">
                        Mahsulotlar
                    </a>

                    @if(auth()->user()->isSuperAdmin())
                        <a class="nav-link rounded-xl px-3 py-2" href="{{ route('super.reports.index') }}">
                            Super hisobot
                        </a>

                        <a class="nav-link rounded-xl px-3 py-2" href="{{ route('super.users.index') }}">
                            Xodimlar
                        </a>
                    @endif
                @endauth

            </nav>

            <div class="flex items-center gap-2">

                @guest
                    <a
                        href="{{ route('login') }}"
                        class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-black text-white hover:bg-slate-700 dark:bg-white dark:text-slate-900">
                        Login
                    </a>
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-black text-white hover:bg-rose-700">
                            Chiqish
                        </button>
                    </form>
                @endguest

            </div>

        </div>

    </header>

    <main class="mx-auto max-w-7xl px-4 py-8">
        @include('partials.flash')
        @yield('content')
    </main>

</div>

<script>
    function toggleTheme() {
        const root = document.documentElement;
        root.classList.toggle('dark');

        localStorage.theme = root.classList.contains('dark')
            ? 'dark'
            : 'light';
    }
</script>

@stack('scripts')

</body>
</html>
