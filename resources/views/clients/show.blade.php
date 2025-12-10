@extends('layout')

@section('title', 'Detalle de cliente')

@section('content')
<div class="container mx-auto p-6">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-xl font-semibold text-slate-100">
            Cliente #{{ $client->id }}
        </h2>
        <a href="{{ route('clients.index') }}" class="text-slate-300 hover:text-white text-sm">
            Volver
        </a>
    </div>

    <div class="rounded-lg border border-slate-700 bg-slate-800/60 p-6">
        <dl class="grid md:grid-cols-2 gap-4 text-slate-200">
            <div>
                <dt class="text-slate-400 text-sm">Nombre</dt>
                <dd class="font-medium">{{ $client->name }}</dd>
            </div>

            <div>
                <dt class="text-slate-400 text-sm">Email</dt>
                <dd class="font-medium">{{ $client->email ?? '—' }}</dd>
            </div>

            <div>
                <dt class="text-slate-400 text-sm">Teléfono</dt>
                <dd class="font-medium">{{ $client->phone ?? '—' }}</dd>
            </div>

            <div>
                <dt class="text-slate-400 text-sm">CIF / NIF</dt>
                <dd class="font-medium">{{ $client->tax_id ?? '—' }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-slate-400 text-sm">Dirección</dt>
                <dd class="font-medium">{{ $client->address ?? '—' }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-slate-400 text-sm">Notas</dt>
                <dd class="font-medium">{{ $client->notes ?? '—' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex gap-2">
            <a href="{{ route('clients.edit', $client) }}
               "class="rounded-md bg-amber-500 hover:bg-amber-600 px-4 py-2 text-white text-sm">
                Editar
            </a>
            <form method="POST"
                  action="{{ route('clients.destroy', $client) }}"
                  onsubmit="return confirm('¿Eliminar cliente?')">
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