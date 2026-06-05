@extends('layouts.app', ['title' => 'Mahsulot qo‘shish'])

@section('content')
    <div class="mx-auto max-w-2xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <h1 class="text-2xl font-black text-slate-900 dark:text-white">
            Mahsulot qo‘shish
        </h1>

        <form method="POST"
              action="{{ route('admin.products.store') }}"
              enctype="multipart/form-data"
              class="mt-6 space-y-4">

            @csrf

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Nomi</span>
                <input name="name" value="{{ old('name') }}" required
                       class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">SKU</span>
                <input name="sku" value="{{ old('sku') }}"
                       class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Rasm</span>
                <input type="file" name="image" accept="image/*"
                       class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Izoh</span>
                <textarea name="description" rows="3"
                          class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">{{ old('description') }}</textarea>
            </label>

            <div class="grid gap-4 md:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Tan narx</span>
                    <input type="number" name="cost_price" value="{{ old('cost_price', 0) }}" required
                           class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
                </label>

                <label class="block">
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Sotish narxi</span>
                    <input type="number" name="sale_price" value="{{ old('sale_price', 0) }}" required
                           class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
                </label>
            </div>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Qoldiq</span>
                <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required
                       class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
            </label>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" checked>
                <span class="font-bold text-slate-700 dark:text-slate-300">Faol</span>
            </label>

            <button class="w-full rounded-2xl bg-indigo-600 px-6 py-4 font-black text-white hover:bg-indigo-700">
                Saqlash
            </button>
        </form>
    </div>
@endsection
