@extends('layout')

@section('title', 'Detalle de producto')

@section('content')
<div class="container mx-auto p-6">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-xl font-semibold text-slate-100">
            Producto #{{ $product->id }}
        </h2>
        <a href="{{ route('products.index') }}" class="text-slate-300 hover:text-white text-sm">
            Volver
        </a>
    </div>

    <div class="rounded-lg border border-slate-700 bg-slate-800/60 p-6">
        <dl class="grid md:grid-cols-2 gap-4 text-slate-200">
            <div>
                <dt class="text-slate-400 text-sm">Nombre</dt>
                <dd class="font-medium">{{ $product->name }}</dd>
            </div>
            <div>
                <dt class="text-slate-400 text-sm">SKU</dt>
                <dd class="font-medium">{{ $product->sku ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-slate-400 text-sm">Precio</dt>
                <dd class="font-medium">
                    {{ $product->price !== null ? number_format($product->price, 2, ',', '.') . ' €' : '—' }}
                </dd>
            </div>
            <div>
                <dt class="text-slate-400 text-sm">Stock</dt>
                <dd class="font-medium">{{ $product->stock ?? '—' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-slate-400 text-sm">Unidad</dt>
                <dd class="font-medium">{{ $product->unit ?? '—' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-slate-400 text-sm">Descripción</dt>
                <dd class="font-medium">{{ $product->description ?? '—' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex gap-2">
            <a href="{{ route('products.edit', $product) }}"
               class="rounded-md bg-amber-500 hover:bg-amber-600 px-4 py-2 text-white text-sm">
                Editar
            </a>
            <form method="POST"
                  action="{{ route('products.destroy', $product) }}"
                  onsubmit="return confirm('¿Eliminar producto?')">
                @csrf
                @method('DELETE')
                <button class="rounded-md bg-red-600 hover:bg-red-700 px-4 py-2 text-white text-sm">
                    Eliminar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection