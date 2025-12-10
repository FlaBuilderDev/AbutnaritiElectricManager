@csrf

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="block text-sm text-slate-300">Nombre *</label>
        <input type="text" name="name"
               value="{{ old('name', $product->name ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">
        @error('name')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm text-slate-300">SKU</label>
        <input type="text" name="sku"
               value="{{ old('sku', $product->sku ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">
        @error('sku')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm text-slate-300">Precio (€)</label>
        <input type="number" step="0.01" name="price"
               value="{{ old('price', $product->price ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">
        @error('price')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm text-slate-300">Stock</label>
        <input type="number" name="stock"
               value="{{ old('stock', $product->stock ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">
        @error('stock')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm text-slate-300">Unidad</label>
        <input type="text" name="unit"
               value="{{ old('unit', $product->unit ?? '') }}"
               placeholder="ud, m, h..."
               class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">
        @error('unit')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm text-slate-300">Descripción</label>
        <textarea name="description" rows="3"
                  class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex gap-2">
    <a href="{{ route('products.index') }}"
       class="rounded-md border border-slate-600 px-4 py-2 text-sm text-slate-200 hover:bg-slate-800">
        Cancelar
    </a>
    <button class="rounded-md bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm text-white">
        Guardar
    </button>
</div>