@extends('layouts.app', ['title' => 'Xodimni tahrirlash'])

@section('content')

    <div class="mx-auto max-w-2xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

        <h1 class="text-2xl font-black text-slate-900 dark:text-white">
            Xodimni tahrirlash
        </h1>

        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            Xodim ma’lumotlarini yangilash.
        </p>

        <form method="POST"
              action="{{ route('super.users.update', $user) }}"
              class="mt-6 space-y-4">

            @csrf
            @method('PUT')

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                    Ism
                </span>

                <input
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-indigo-600 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                    Email
                </span>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-indigo-600 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                    Role
                </span>

                <select
                    name="role"
                    required
                    class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-indigo-600 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">

                    <option value="admin" @selected(old('role', $user->role) === 'admin')>
                        Admin
                    </option>

                    <option value="super_admin" @selected(old('role', $user->role) === 'super_admin')>
                        Superadmin
                    </option>

                </select>
            </label>

            <div class="rounded-2xl bg-amber-50 p-4 text-sm font-bold text-amber-700 dark:bg-amber-950/40">
                Parolni o‘zgartirmoqchi bo‘lmasangiz, parol joylarini bo‘sh qoldiring.
            </div>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                    Yangi parol
                </span>

                <input
                    type="password"
                    name="password"
                    class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-indigo-600 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
                    Yangi parolni tasdiqlash
                </span>

                <input
                    type="password"
                    name="password_confirmation"
                    class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-indigo-600 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </label>

            <div class="flex gap-3">
                <a href="{{ route('super.users.index') }}"
                   class="flex-1 rounded-2xl bg-slate-200 px-6 py-4 text-center font-black text-slate-700 hover:bg-slate-300 dark:bg-slate-800 dark:text-white dark:hover:bg-slate-700">
                    Orqaga
                </a>

                <button class="flex-1 rounded-2xl bg-indigo-600 px-6 py-4 font-black text-white hover:bg-indigo-700">
                    Yangilash
                </button>
            </div>

        </form>
    </div>

@endsection
