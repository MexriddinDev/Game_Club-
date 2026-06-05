@extends('layouts.app', ['title' => 'Xodimlar'])

@section('content')

    <div class="space-y-6">

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white">
                        Xodimlar
                    </h1>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Admin va superadmin xodimlarni shu yerdan boshqaring.
                    </p>
                </div>

                <a href="{{ route('super.users.create') }}"
                   class="rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-black text-white hover:bg-indigo-700">
                    Xodim qo‘shish
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Ism</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">Role</th>
                        <th class="px-5 py-4">Yaratilgan</th>
                        <th class="px-5 py-4 text-right">Amal</th>
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">
                            <td class="px-5 py-4 font-black text-slate-900 dark:text-white">
                                {{ $user->name }}

                                @if($user->id === auth()->id())
                                    <span class="ml-2 rounded-xl bg-indigo-100 px-2 py-1 text-xs font-black text-indigo-700">
                                        Siz
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ $user->email }}
                            </td>

                            <td class="px-5 py-4">
                                @if($user->role === 'super_admin')
                                    <span class="rounded-xl bg-emerald-100 px-3 py-1 text-xs font-black text-emerald-700">
                                        Superadmin
                                    </span>
                                @else
                                    <span class="rounded-xl bg-slate-100 px-3 py-1 text-xs font-black text-slate-700">
                                        Admin
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                                {{ $user->created_at?->format('d.m.Y H:i') }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('super.users.edit', $user) }}"
                                       class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-black text-white hover:bg-indigo-700">
                                        Tahrirlash
                                    </a>

                                    @if($user->id !== auth()->id())
                                        <form method="POST"
                                              action="{{ route('super.users.destroy', $user) }}"
                                              onsubmit="return confirm('Xodimni o‘chirishni tasdiqlaysizmi?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="rounded-xl bg-rose-600 px-3 py-2 text-xs font-black text-white hover:bg-rose-700">
                                                O‘chirish
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Xodim yo‘q.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-800">
                {{ $users->links() }}
            </div>
        </div>

    </div>

@endsection
