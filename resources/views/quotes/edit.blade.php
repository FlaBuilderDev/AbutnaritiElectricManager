<x-app-layout>
    <style>
        /* Arreglo para el autocompletar de Chrome en modo oscuro */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #0f172a inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
            caret-color: white;
        }
    </style>

    <div class="py-12 bg-[#0f172a] min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-3xl font-bold text-white">Presupuesto #{{ $quote->number ?? $quote->id }}</h2>
                    <p class="text-gray-400">Total actual: <span class="text-green-400 font-bold">{{ number_format($quote->total, 2) }}€</span></p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('quotes.index') }}" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition">
                        &larr; Volver
                    </a>
                    <a href="{{ route('quotes.pdf', $quote) }}" target="_blank" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-500 transition shadow-lg shadow-purple-900/20">
                        📄 Descargar PDF
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 rounded-lg bg-green-900/50 border border-green-700 text-green-100 font-medium">
                    ✅ {{ session('success') }}
                </div>
            @endif
            
            @if($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-900/50 border border-red-700 text-red-100 font-medium">
                    ⚠️ Revisa los errores en el formulario de añadir línea.
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl overflow-hidden">
                        <div class="p-5 border-b border-gray-700 bg-gray-800/30">
                            <h3 class="text-lg font-bold text-white">Conceptos / Productos</h3>
                        </div>
                        
                        <table class="w-full text-left text-sm text-gray-400">
                            <thead class="bg-[#0f172a] text-gray-200 uppercase font-bold text-xs tracking-wider">
                                <tr>
                                    <th class="px-4 py-3">Descripción</th>
                                    <th class="px-2 py-3 text-center w-20">Cant.</th>
                                    <th class="px-2 py-3 text-right w-28">Precio</th>
                                    <th class="px-4 py-3 text-right w-28">Total</th>
                                    <th class="px-4 py-3 text-right w-20">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                @forelse($quote->items as $item)
                                    <tr class="hover:bg-gray-800/50 transition group">
                                        
                                        <td class="px-4 py-2">
                                            <input type="text" name="description" value="{{ $item->description }}" form="form-update-{{ $item->id }}"
                                                class="w-full bg-transparent border-0 border-b border-transparent focus:border-blue-500 focus:ring-0 text-white text-sm px-0 py-1 transition"
                                            >
                                        </td>

                                        <td class="px-2 py-2">
                                            <input type="number" name="quantity" value="{{ $item->quantity + 0 }}" step="0.01" form="form-update-{{ $item->id }}"
                                                class="w-full bg-transparent border-0 border-b border-transparent focus:border-blue-500 focus:ring-0 text-white text-center text-sm px-0 py-1 transition"
                                            >
                                        </td>

                                        <td class="px-2 py-2">
                                            <input type="number" name="price" value="{{ $item->price }}" step="0.01" form="form-update-{{ $item->id }}"
                                                class="w-full bg-transparent border-0 border-b border-transparent focus:border-blue-500 focus:ring-0 text-white text-right text-sm px-0 py-1 transition"
                                            >
                                        </td>

                                        <td class="px-4 py-2 text-right font-bold text-blue-400">
                                            {{ number_format($item->total, 2) }}€
                                        </td>

                                        <td class="px-4 py-2 text-right flex justify-end items-center gap-2">
                                            
                                            <form id="form-update-{{ $item->id }}" action="{{ route('quotes.lines.update', $item->id) }}" method="POST">
                                                @csrf @method('PUT')
                                                <button type="submit" class="text-green-500 hover:text-green-400 p-1 hover:bg-green-900/30 rounded transition" title="Guardar cambios">
                                                    💾
                                                </button>
                                            </form>

                                            <form action="{{ route('quotes.lines.destroy', $item->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="text-red-500 hover:text-red-400 p-1 hover:bg-red-900/30 rounded transition" title="Eliminar línea">
                                                    🗑️
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center">
                                            <p class="text-gray-500 italic mb-2">Este presupuesto está vacío.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-900/80 border-t border-gray-700">
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-right font-bold text-white uppercase text-xs tracking-widest">TOTAL</td>
                                    <td class="px-6 py-4 text-right font-bold text-2xl text-green-400">{{ number_format($quote->total, 2) }}€</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>

                        <div class="border-t border-gray-700 mt-6">
                            
                            <div class="p-5 bg-blue-900/20 border-b border-gray-700 rounded-t-xl">
                                <h4 class="text-xs font-bold text-blue-400 mb-3 uppercase tracking-wider flex items-center gap-2">
                                    📦 Añadir desde Catálogo
                                </h4>
                                <form action="{{ route('quotes.lines.store', $quote) }}" method="POST" class="flex gap-3 items-end">
                                    @csrf
                                    <div class="flex-1">
                                        <label class="block text-[10px] text-blue-300 mb-1 uppercase font-bold">Producto</label>
                                        <select name="product_id" class="w-full bg-[#0f172a] border border-blue-500/50 rounded text-white text-sm p-2.5 focus:border-blue-500 cursor-pointer">
                                            <option value="">-- Selecciona un producto --</option>
                                            @foreach($products as $prod)
                                                <option value="{{ $prod->id }}">
                                                    {{ $prod->name }} ({{ number_format($prod->price, 2) }}€)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="w-24">
                                        <label class="block text-[10px] text-blue-300 mb-1 uppercase font-bold">Cant.</label>
                                        <input type="number" name="quantity" value="1" step="0.01" min="0.01" 
                                            class="w-full bg-[#0f172a] border border-blue-500/50 rounded text-white text-sm p-2.5 text-center focus:border-blue-500">
                                    </div>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 px-6 rounded text-sm transition shadow-lg shadow-blue-900/30">
                                        Añadir
                                    </button>
                                </form>
                            </div>

                            <div class="p-5 bg-gray-800/30 rounded-b-xl">
                                <h4 class="text-xs font-bold text-gray-500 mb-3 uppercase tracking-wider flex items-center gap-2">
                                    ✍️ Añadir Manualmente
                                </h4>
                                <form action="{{ route('quotes.lines.store', $quote) }}" method="POST" class="flex flex-col md:flex-row gap-3 items-end">
                                    @csrf
                                    <div class="flex-1 w-full">
                                        <input type="text" name="description" placeholder="Descripción personalizada (que no está en catálogo)..." 
                                            class="w-full bg-[#0f172a] border border-gray-600 rounded text-white text-sm p-2.5 focus:border-gray-400 placeholder-gray-600">
                                    </div>
                                    <div class="w-full md:w-24">
                                        <input type="number" name="quantity" value="1" step="0.01" min="0.01" placeholder="1"
                                            class="w-full bg-[#0f172a] border border-gray-600 rounded text-white text-sm p-2.5 text-center focus:border-gray-400">
                                    </div>
                                    <div class="w-full md:w-32">
                                        <input type="number" name="price" step="0.01" min="0" placeholder="Precio €" 
                                            class="w-full bg-[#0f172a] border border-gray-600 rounded text-white text-sm p-2.5 text-right focus:border-gray-400">
                                    </div>
                                    <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-white font-bold py-2.5 px-4 rounded text-sm transition">
                                        Añadir
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl p-6 sticky top-6">
                        <h3 class="text-lg font-bold text-white mb-4 border-b border-gray-700 pb-3">Datos Generales</h3>
                        
                        <form action="{{ route('quotes.update', $quote) }}" method="POST" class="space-y-5">
                            @csrf @method('PUT')

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Cliente</label>
                                <select name="client_id" class="w-full bg-[#0f172a] border border-gray-600 rounded text-white text-sm p-2.5 focus:border-blue-500">
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ $quote->client_id == $client->id ? 'selected' : '' }}>
                                            {{ $client->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Fecha de Emisión</label>
                                <input type="date" name="date" value="{{ \Carbon\Carbon::parse($quote->date)->format('Y-m-d') }}" 
                                    class="w-full bg-[#0f172a] border border-gray-600 rounded text-white text-sm p-2.5 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Estado</label>
                                <select name="status" class="w-full bg-[#0f172a] border border-gray-600 rounded text-white text-sm p-2.5 focus:border-blue-500">
                                    <option value="draft" {{ $quote->status == 'draft' ? 'selected' : '' }}>📝 Borrador</option>
                                    <option value="sent" {{ $quote->status == 'sent' ? 'selected' : '' }}>📩 Enviado</option>
                                    <option value="accepted" {{ $quote->status == 'accepted' ? 'selected' : '' }}>✅ Aceptado</option>
                                    <option value="rejected" {{ $quote->status == 'rejected' ? 'selected' : '' }}>❌ Rechazado</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Notas / Condiciones</label>
                                <textarea name="notes" rows="6" class="w-full bg-[#0f172a] border border-gray-600 rounded text-white text-sm p-2.5 focus:border-blue-500" placeholder="Ej: Forma de pago...">{{ $quote->notes }}</textarea>
                            </div>

                            <button type="submit" class="w-full bg-green-600 hover:bg-green-500 text-white font-bold py-3 rounded-lg transition shadow-lg shadow-green-900/20 uppercase text-xs tracking-wider">
                                Guardar Cambios
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>