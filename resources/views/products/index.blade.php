<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        <div class="bg-[#1e293b] border border-gray-700 rounded-xl shadow-lg p-6 mb-6 flex justify-between items-center">
            <h2 class="font-bold text-2xl text-white tracking-wide">
                Productos y Servicios
            </h2>
            <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded-lg transition shadow-lg shadow-blue-900/20">
                + Nuevo Producto
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        
        @if (session('success'))
            <div class="bg-green-900/50 border border-green-700 text-green-100 px-4 py-3 rounded-lg relative mb-6">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="bg-[#1e293b] overflow-hidden shadow-xl sm:rounded-xl border border-gray-700">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-[#0f172a]">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Producto</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">SKU</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-wider">Stock</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Precio</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-[#1e293b] divide-y divide-gray-700">
                    @forelse ($products as $p)
                        <tr class="hover:bg-gray-800/50 transition">
                            <td class="px-6 py-4">
                                <div class="text-white font-bold">{{ $p->name }}</div>
                                <div class="text-xs text-gray-500">{{ Str::limit($p->description, 40) }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-sm font-mono">
                                {{ $p->sku ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($p->type === 'servicio')
                                    <span class="px-2 py-1 text-xs font-bold text-blue-300 bg-blue-900/50 rounded">Servicio</span>
                                @elseif($p->stock > 0)
                                    <span class="px-2 py-1 text-xs font-bold text-green-300 bg-green-900/50 rounded">{{ $p->stock }} {{ $p->unit }}</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-bold text-red-300 bg-red-900/50 rounded">Agotado</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right text-green-400 font-mono font-bold text-lg">
                                {{ number_format($p->price, 2) }}€
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <a href="{{ route('products.edit', $p) }}" class="text-blue-400 hover:text-blue-300 mr-3 font-semibold">Editar</a>
                                <form action="{{ route('products.destroy', $p) }}" method="POST" class="inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 font-semibold" onclick="return confirm('¿Seguro?')">Borrar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                No hay productos en el catálogo aún.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>