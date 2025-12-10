@extends('layout')

@section('title', 'Ítems del presupuesto')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-semibold text-white mb-6">
        Ítems del presupuesto #{{ $quote->number }}
    </h1>

    @if(session('ok'))
        <div class="mb-4 rounded bg-green-700/30 text-green-300 border border-green-600 p-3">
            {{ session('ok') }}
        </div>
    @endif

    <form action="{{ route('quotes.items.update', $quote) }}" method="POST" id="items-form">
        @csrf

        <div class="overflow-x-auto bg-slate-800 rounded-lg shadow-md">
            <table class="min-w-full border border-slate-700 text-sm">
                <thead class="bg-slate-900 text-slate-200">
                    <tr>
                        <th class="px-4 py-2 text-left w-48">Producto</th>
                        <th class="px-4 py-2 text-left">Descripción</th>
                        <th class="px-4 py-2 text-center w-24">Cant.</th>
                        <th class="px-4 py-2 text-right w-32">Precio</th>
                        <th class="px-4 py-2 text-right w-32">Total</th>
                        <th class="px-4 py-2 text-center w-10"></th>
                    </tr>
                </thead>
    <tbody id="items-body" class="divide-y divide-slate-700">
        @php
            // Usamos los ítems que vienen del controlador, o colección vacía
            $items = $items ?? collect();
        @endphp

        @forelse ($items as $index => $item)
            <tr class="item-row">
                {{-- PRODUCTO --}}
                <td class="px-4 py-2">
                    <select
                        name="items[{{ $index }}][product_id]"
                        class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-white product-select"
                    >
                        <option value="">Sin producto</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}"
                                {{ $product->id == $item->product_id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </td>

                {{-- DESCRIPCIÓN --}}
                <td class="px-4 py-2">
                    <input
                        type="text"
                        name="items[{{ $index }}][description]"
                        class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-white description-input"
                        placeholder="Descripción del trabajo o material"
                        value="{{ $item->description }}"
                    >
                </td>

                {{-- CANTIDAD --}}
                <td class="px-4 py-2 text-center">
                    <input
                        type="number"
                        name="items[{{ $index }}][quantity]"
                        class="w-20 bg-slate-900 border border-slate-700 rounded px-2 py-1 text-white text-right quantity-input"
                        min="0"
                        step="1"
                        value="{{ $item->quantity }}"
                    >
                </td>

                {{-- PRECIO --}}
                <td class="px-4 py-2 text-right">
                    <input
                        type="number"
                        name="items[{{ $index }}][price]"
                        class="w-24 bg-slate-900 border border-slate-700 rounded px-2 py-1 text-white text-right price-input"
                        min="0"
                        step="0.01"
                        value="{{ $item->price }}"
                    >
                </td>

                {{-- TOTAL (texto) --}}
                <td class="px-4 py-2 text-right text-slate-100">
                    <span class="item-total">
                        {{ number_format($item->total ?? ($item->quantity * $item->price), 2, ',', '.') }} €
                    </span>
                </td>

                {{-- BOTÓN BORRAR --}}
                <td class="px-4 py-2 text-center">
                    <button type="button"
                        class="remove-row text-red-400 hover:text-red-300 text-xs">
                        X
                    </button>
                </td>
            </tr>
        @empty
            {{-- Si no hay ítems guardados, mostramos 1 fila vacía (index 0) --}}
            <tr class="item-row">
                <td class="px-4 py-2">
                    <select
                        name="items[0][product_id]"
                        class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-white product-select"
                    >
                        <option value="">Sin producto</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </td>

                <td class="px-4 py-2">
                    <input
                        type="text"
                        name="items[0][description]"
                        class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-white description-input"
                        placeholder="Descripción del trabajo o material"
                    >
                </td>

                <td class="px-4 py-2 text-center">
                    <input
                        type="number"
                        name="items[0][quantity]"
                        class="w-20 bg-slate-900 border border-slate-700 rounded px-2 py-1 text-white text-right quantity-input"
                        min="0"
                        step="1"
                        value="1"
                    >
                </td>

                <td class="px-4 py-2 text-right">
                    <input
                        type="number"
                        name="items[0][price]"
                        class="w-24 bg-slate-900 border border-slate-700 rounded px-2 py-1 text-white text-right price-input"
                        min="0"
                        step="0.01"
                        value="0"
                    >
                </td>

                <td class="px-4 py-2 text-right text-slate-100">
                    <span class="item-total">0,00 €</span>
                </td>

                <td class="px-4 py-2 text-center">
                    <button type="button"
                        class="remove-row text-red-400 hover:text-red-300 text-xs">
                        X
                    </button>
                </td>
            </tr>
        @endforelse
    </tbody>


                <tfoot class="bg-slate-900 text-slate-100">
                    <tr>
                        <td colspan="3" class="px-4 py-3">
                            <button type="button" id="add-row"
                                class="bg-slate-700 hover:bg-slate-600 text-white px-3 py-1 rounded text-sm">
                                + Añadir línea
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold">
                            Total:
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-green-400 text-lg">
                            <span id="quote-total">0,00 €</span>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-6 flex justify-between">
            <a href="{{ route('quotes.edit', $quote) }}"
               class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded">
                Volver al presupuesto
            </a>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Guardar ítems
            </button>
        </div>
    </form>
</div>

{{-- Script para totales en tiempo real --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const itemsBody   = document.getElementById('items-body');
    const addRowBtn   = document.getElementById('add-row');
    const quoteTotal  = document.getElementById('quote-total');
    
    let rowIndex = {{ max(($items ?? collect())->count() - 1, 0) }};

    // Recalcular total de UNA fila 
    function recalcRow(row) {
        const qtyInput   = row.querySelector('.quantity-input');
        const priceInput = row.querySelector('.price-input');
        const totalSpan  = row.querySelector('.item-total');

        const qty   = parseFloat(qtyInput.value.replace(',', '.'))   || 0;
        const price = parseFloat(priceInput.value.replace(',', '.')) || 0;
        const total = qty * price;

        totalSpan.textContent = total.toFixed(2).replace('.', ',') + ' €';

        recalcQuoteTotal();
    }

    // Recalcular total del presupuesto (suma de todas las filas)
    function recalcQuoteTotal() {
        let total = 0;

        itemsBody.querySelectorAll('.item-row').forEach(row => {
            const span = row.querySelector('.item-total');
            if (!span) return;

            const text  = span.textContent.replace('€', '').trim().replace('.', '').replace(',', '.');
            const value = parseFloat(text) || 0;

            total += value;
        });

        quoteTotal.textContent = total.toFixed(2).replace('.', ',') + ' €';
    }

    // Añadir nueva fila
    addRowBtn.addEventListener('click', () => {
        rowIndex++;

        const template = itemsBody.querySelector('.item-row');
        const newRow   = template.cloneNode(true);

        // Limpiar valores
        newRow.querySelectorAll('input').forEach(input => {
            if (input.classList.contains('quantity-input')) {
                input.value = 1;
            } else if (input.classList.contains('price-input')) {
                input.value = 0;
            } else {
                input.value = '';
            }
        });

        newRow.querySelector('.item-total').textContent = '0,00 €';

        // Actualizar names con el nuevo índice
        newRow.querySelectorAll('select, input').forEach(el => {
            const oldName = el.getAttribute('name');
            const newName = oldName.replace(/\[\d+\]/, '[' + rowIndex + ']');
            el.setAttribute('name', newName);
        });

        itemsBody.appendChild(newRow);
        attachRowEvents(newRow);
        recalcQuoteTotal();
    });

    // Asignar eventos a una fila (cantidad / precio / eliminar)
    function attachRowEvents(row) {
        const qtyInput   = row.querySelector('.quantity-input');
        const priceInput = row.querySelector('.price-input');
        const removeBtn  = row.querySelector('.remove-row');

        qtyInput.addEventListener('input',   () => recalcRow(row));
        priceInput.addEventListener('input', () => recalcRow(row));

        removeBtn.addEventListener('click', () => {
            // Si solo queda una fila, la limpiamos pero no la borramos
            const allRows = itemsBody.querySelectorAll('.item-row');
            if (allRows.length === 1) {
                qtyInput.value = 1;
                priceInput.value = 0;
                row.querySelector('.description-input').value = '';
                row.querySelector('.product-select').value = '';
                recalcRow(row);
            } else {
                row.remove();
                recalcQuoteTotal();
            }
        });
    }

    // Inicializar la primera fila
    itemsBody.querySelectorAll('.item-row').forEach(row => attachRowEvents(row));
    recalcQuoteTotal();
});
</script>
@endsection