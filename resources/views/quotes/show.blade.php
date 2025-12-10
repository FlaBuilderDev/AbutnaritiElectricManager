@extends('layout')

@section('title', 'Detalle presupuesto')

@section('content')
<div class="container mx-auto p-6" id="quote-page">
    <div class="flex justify-between items-center mb-6 no-print">
        <h1 class="text-2xl font-semibold text-white">
            Presupuesto #{{ $quote->number }}
        </h1>

        <div class="flex gap-3">
            {{-- Editar --}}
            <a href="{{ route('quotes.edit', $quote) }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Editar presupuesto
            </a>

            {{-- Descargar PDF (DomPDF) --}}
            <a href="{{ route('quotes.pdf', $quote) }}"
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded">
                Descargar PDF
            </a>

            {{-- Imprimir desde navegador (opcional) --}}
            <button type="button"
                    onclick="window.print()"
                    class="bg-slate-600 hover:bg-slate-500 text-white px-4 py-2 rounded">
                Imprimir
            </button>
        </div>
    </div>

    {{-- Datos generales --}}
    <div class="bg-slate-800 p-4 rounded-lg shadow mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-slate-200">
            <div>
                <p><span class="font-semibold">Cliente:</span> {{ $quote->client->name }}</p>
                <p><span class="font-semibold">Email:</span> {{ $quote->client->email }}</p>
            </div>
            <div>
                <p>
                    <span class="font-semibold">Fecha:</span>
                    {{ $quote->date->format('d/m/Y') }}
                </p>
                <p>
                    <span class="font-semibold">Estado:</span>
                    {{ ucfirst($quote->status) }}
                </p>
            </div>
        </div>

        @if($quote->notes)
            <div class="mt-4">
                <p class="font-semibold text-slate-300 mb-1">Notas:</p>
                <p class="text-slate-200 whitespace-pre-line">
                    {{ $quote->notes }}
                </p>
            </div>
        @endif
    </div>

    {{-- Líneas / items --}}
    <div class="bg-slate-800 p-4 rounded-lg shadow mb-6">
        <h2 class="text-xl font-semibold text-white mb-4">Líneas del presupuesto</h2>

        @if($quote->items->isEmpty())
            <p class="text-slate-300">Este presupuesto no tiene líneas todavía.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full border border-slate-700 text-sm text-slate-100">
                    <thead class="bg-slate-900">
                        <tr>
                            <th class="px-3 py-2 text-left">Producto</th>
                            <th class="px-3 py-2 text-left">Descripción</th>
                            <th class="px-3 py-2 text-right">Cant.</th>
                            <th class="px-3 py-2 text-right">Precio (€)</th>
                            <th class="px-3 py-2 text-right">Total línea (€)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($quote->items as $item)
                            <tr class="border-t border-slate-700">
                                <td class="px-3 py-2">
                                    {{ $item->product?->name ?? 'Sin producto' }}
                                </td>
                                <td class="px-3 py-2">
                                    {{ $item->description }}
                                </td>
                                <td class="px-3 py-2 text-right">
                                    {{ number_format($item->quantity, 2, ',', '.') }}
                                </td>
                                <td class="px-3 py-2 text-right">
                                    {{ number_format($item->price, 2, ',', '.') }}
                                </td>
                                <td class="px-3 py-2 text-right">
                                    {{ number_format($item->total, 2, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-900">
                        <tr>
                            <td colspan="4" class="px-3 py-2 text-right font-semibold">
                                Total presupuesto
                            </td>
                            <td class="px-3 py-2 text-right font-semibold">
                                {{ number_format($quote->total, 2, ',', '.') }} €
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>

    <div class="flex justify-between no-print">
        <a href="{{ route('quotes.index') }}"
           class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded">
            Volver al listado
        </a>
    </div>
</div>

{{-- Estilos para impresión --}}
<style>
@media print {
    body {
        background: #ffffff !important;
    }
    .no-print {
        display: none !important;
    }
    #quote-page {
        padding: 0 !important;
        margin: 0 !important;
        width: 100%;
    }
}
</style>
@endsection