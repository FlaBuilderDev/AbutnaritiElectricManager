@csrf

<div class="grid gap-4 md:grid-cols-2">

    {{-- Nombre --}}
    <div>
        <label class="block text-sm text-slate-300">Nombre *</label>
        <input type="text" name="name"
               value="{{ old('name', $client->name ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">
        @error('name')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email --}}
    <div>
        <label class="block text-sm text-slate-300">Email</label>
        <input type="email" name="email"
               value="{{ old('email', $client->email ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">
        @error('email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Teléfono --}}
    <div>
        <label class="block text-sm text-slate-300">Teléfono</label>
        <input type="text" name="phone"
               value="{{ old('phone', $client->phone ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">
        @error('phone')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- CIF / NIF (opcional) --}}
    <div>
        <label class="block text-sm text-slate-300">CIF / NIF</label>
        <input type="text" name="tax_id"
               value="{{ old('tax_id', $client->tax_id ?? '') }}"
               class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">
        @error('tax_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Dirección (ocupa toda la fila) --}}
    <div class="md:col-span-2">
        <label class="block text-sm text-slate-300">Dirección</label>
        <textarea name="address" rows="2"
                  class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">{{ old('address', $client->address ?? '') }}</textarea>
        @error('address')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Notas --}}
    <div class="md:col-span-2">
        <label class="block text-sm text-slate-300">Notas</label>
        <textarea name="notes" rows="3"
                  class="mt-1 w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-slate-100 text-sm">{{ old('notes', $client->notes ?? '') }}</textarea>
        @error('notes')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex gap-2">
    <a href="{{ route('clients.index') }}"
       class="rounded-md border border-slate-600 px-4 py-2 text-sm text-slate-200 hover:bg-slate-800">
        Cancelar
    </a>
    <button class="rounded-md bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm text-white">
        Guardar
    </button>
</div>