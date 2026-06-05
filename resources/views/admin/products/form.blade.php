@php($editing = filled($product))

<style>
    .form-input{
        width:100%;
        background:#ffffff;
        border:1px solid #cbd5e1;
        color:#0f172a;
        transition:.2s ease;
    }

    .form-input::placeholder{
        color:#94a3b8;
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

    .form-checkbox{
        width:18px;
        height:18px;
        accent-color:#4f46e5;
    }
</style>

<label class="block">
    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
        Nomi
    </span>

    <input
        name="name"
        value="{{ old('name', $product->name ?? '') }}"
        required
        class="form-input mt-2 rounded-2xl px-4 py-3">
</label>

<label class="block">
    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
        SKU
    </span>

    <input
        name="sku"
        value="{{ old('sku', $product->sku ?? '') }}"
        class="form-input mt-2 rounded-2xl px-4 py-3">
</label>

<label class="block">
    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
        Mahsulot rasmi
    </span>

    @if($editing && !empty($product->image_path))
        <div class="mt-2">
            <img
                src="{{ asset('storage/'.$product->image_path) }}"
                alt="{{ $product->name }}"
                class="h-32 w-32 rounded-2xl border border-slate-200 object-cover dark:border-slate-700">
        </div>
    @endif

    <input
        type="file"
        name="image"
        accept="image/*"
        class="form-input mt-2 rounded-2xl px-4 py-3">

    <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">
        JPG, JPEG, PNG yoki WEBP. Maksimum 2MB.
    </span>
</label>

<div class="grid gap-4 md:grid-cols-3">
    <label class="block">
        <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
            Tan narx
        </span>

        <input
            type="number"
            name="cost_price"
            min="0"
            step="100"
            value="{{ old('cost_price', $product->cost_price ?? 0) }}"
            required
            class="form-input mt-2 rounded-2xl px-4 py-3">
    </label>

    <label class="block">
        <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
            Sotish narxi
        </span>

        <input
            type="number"
            name="sale_price"
            min="0"
            step="100"
            value="{{ old('sale_price', $product->sale_price ?? 0) }}"
            required
            class="form-input mt-2 rounded-2xl px-4 py-3">
    </label>

    <label class="block">
        <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
            Qoldiq
        </span>

        <input
            type="number"
            name="stock_quantity"
            min="0"
            value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}"
            required
            class="form-input mt-2 rounded-2xl px-4 py-3">
    </label>
</div>

<label class="block">
    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">
        Izoh
    </span>

    <textarea
        name="description"
        rows="4"
        class="form-input mt-2 rounded-2xl px-4 py-3">{{ old('description', $product->description ?? '') }}</textarea>
</label>

<label class="flex items-center gap-3 text-sm font-bold text-slate-700 dark:text-slate-300">
    <input type="hidden" name="is_active" value="0">

    <input
        type="checkbox"
        name="is_active"
        value="1"
        class="form-checkbox"
        @checked(old('is_active', $product->is_active ?? true))>

    Faol
</label>
