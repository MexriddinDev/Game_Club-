@extends('layouts.app', ['title' => 'Admin login'])

@push('head')
    <style>
        .login-card{
            background:#ffffff;
            border:1px solid #e2e8f0;
            box-shadow:0 16px 40px rgba(15,23,42,.12);
        }

        .dark .login-card{
            background:#111827;
            border-color:#334155;
        }

        .form-input{
            width:100%;
            background:#ffffff;
            border:1px solid #cbd5e1;
            color:#0f172a;
            transition:.2s ease;
        }

        .form-input:focus{
            outline:none;
            border-color:#4f46e5;
            box-shadow:0 0 0 4px #e0e7ff;
        }

        .dark .form-input{
            background:#0f172a;
            border-color:#475569;
            color:#f8fafc;
        }

        .dark .form-input:focus{
            box-shadow:0 0 0 4px rgba(79,70,229,.28);
        }

        .login-btn{
            background:#4f46e5;
            transition:.2s ease;
        }

        .login-btn:hover{
            background:#4338ca;
            transform:translateY(-1px);
        }

        .check{
            width:18px;
            height:18px;
            accent-color:#4f46e5;
        }
    </style>
@endpush

@section('content')

    <div class="mx-auto max-w-md login-card rounded-3xl p-8">

        <div class="mb-6 border-b border-slate-200 pb-5 dark:border-slate-700">
            <h1 class="text-3xl font-black text-slate-900 dark:text-white">
                Admin / Super-admin login
            </h1>

            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Tizimga kirish uchun email va parolingizni kiriting.
            </p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                    Email
                </span>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="form-input mt-2 rounded-2xl px-4 py-3">
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                    Parol
                </span>

                <input
                    type="password"
                    name="password"
                    required
                    class="form-input mt-2 rounded-2xl px-4 py-3">
            </label>

            <label class="flex items-center gap-3 text-sm font-bold text-slate-600 dark:text-slate-300">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="check">
                Eslab qolish
            </label>

            <button class="login-btn w-full rounded-2xl px-6 py-4 font-black text-white">
                Kirish
            </button>
        </form>

    </div>

@endsection
