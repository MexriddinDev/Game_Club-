@extends('layouts.app', ['title' => 'Mahsulotni tahrirlash'])

@section('content')
    <div class="mx-auto max-w-2xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <h1 class="text-2xl font-black text-slate-900 dark:text-white">
            Mahsulotni tahrirlash
        </h1>

        <form method="POST"
              action="{{ route('admin.products.update', $product) }}"
              enctype="multipart/form-data"
              class="mt-6 space-y-4">

            @csrf
            @method('PUT')

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Nomi</span>
                <input name="name" value="{{ old('name', $product->name) }}" required
                       class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">SKU</span>
                <input name="sku" value="{{ old('sku', $product->sku) }}"
                       class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Rasm</span>

                @if($product->image_path)
                    <img src="{{ asset('storage/'.$product->image_path) }}"
                         class="mb-3 mt-2 h-32 w-32 rounded-2xl object-cover">
                @endif

                <input type="file" name="image" accept="image/*"
                       class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Izoh</span>
                <textarea name="description" rows="3"
                          class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">{{ old('description', $product->description) }}</textarea>
            </label>

            <div class="grid gap-4 md:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Tan narx</span>
                    <input type="number" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" required
                           class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
                </label>

                <label class="block">
                    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Sotish narxi</span>
                    <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" required
                           class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
                </label>
            </div>

            <label class="block">
                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">Qoldiq</span>
                <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required
                       class="mt-2 w-full rounded-2xl border px-4 py-3 dark:bg-slate-800 dark:text-white">
            </label>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))>
                <span class="font-bold text-slate-700 dark:text-slate-300">Faol</span>
            </label>

            <button class="w-full rounded-2xl bg-indigo-600 px-6 py-4 font-black text-white hover:bg-indigo-700">
                Yangilash
            </button>
        </form>
    </div>
@endsection
