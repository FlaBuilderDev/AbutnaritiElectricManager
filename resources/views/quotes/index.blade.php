<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        <div class="bg-[#1e293b] border border-gray-700 rounded-xl shadow-lg p-6 mb-6 flex justify-between items-center">
            <h2 class="font-bold text-2xl text-white tracking-wide">
                Presupuestos
            </h2>
            <a href="{{ route('quotes.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded-lg transition shadow-lg shadow-blue-900/20">
                + Nuevo Presupuesto
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        
        @if (session('success'))
            <div class="bg-green-900/50 border border-green-700 text-green-100 px-4 py-3 rounded-lg relative mb-6">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-[#1e293b] overflow-hidden shadow-xl sm:rounded-xl border border-gray-700">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-[#0f172a]">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Nº</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Cliente</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Total (€)</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-[#1e293b] divide-y divide-gray-700">
                    @forelse ($quotes as $quote)
                        <tr class="hover:bg-gray-800/50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-white font-mono">
                                #{{ $quote->id }} </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-300">
                                {{ $quote->client->name ?? '—' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-400">
                                {{ $quote->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded font-bold
                                    {{ $quote->status == 'accepted' ? 'bg-green-900 text-green-300' : 
                                      ($quote->status == 'sent' ? 'bg-yellow-900 text-yellow-300' : 'bg-gray-700 text-gray-300') }}">
                                    {{ ucfirst($quote->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-white">
                                {{ number_format($quote->total, 2, ',', '.') }} €
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium flex justify-end gap-2">
                                {{-- Ver / Editar --}}
                                <a href="{{ route('quotes.edit', $quote) }}" class="text-blue-400 hover:text-blue-300">Editar</a>
                                
                                {{-- PDF --}}
                                <a href="{{ route('quotes.pdf', $quote) }}" target="_blank" class="text-purple-400 hover:text-purple-300 mx-2">PDF</a>

                                {{-- Eliminar --}}
                                <form action="{{ route('quotes.destroy', $quote) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('¿Seguro?')">Borrar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <p class="text-gray-400 text-lg">No hay presupuestos creados aún.</p>
                                    <p class="text-gray-600 text-sm">Crea el primero con el botón de arriba.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-6">
            {{ $quotes->links() }}
        </div>
    </div>
</x-app-layout>