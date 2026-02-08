<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        <div class="bg-[#1e293b] border border-gray-700 rounded-xl shadow-lg p-6 mb-6 flex justify-between items-center">
            <h2 class="font-bold text-2xl text-white tracking-wide">Gestión de Trabajos</h2>
            <a href="{{ route('works.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded-lg transition shadow-lg shadow-blue-900/20">
                + Nuevo Trabajo
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        
        @if (session('success') || session('ok'))
            <div class="bg-green-900/50 border border-green-700 text-green-100 px-4 py-3 rounded-lg relative mb-6">
                ✅ {{ session('success') ?? session('ok') }}
            </div>
        @endif

        <div class="bg-[#1e293b] overflow-hidden shadow-xl sm:rounded-xl border border-gray-700">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-[#0f172a]">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">OT</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Trabajo</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Cliente</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-wider">Horas</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-[#1e293b] divide-y divide-gray-700">
                    @forelse ($works as $work)
                        <tr class="hover:bg-gray-800/50 transition">
                            <td class="px-6 py-4 text-blue-400 font-mono text-sm font-bold">
                                #{{ str_pad($work->order_id, 3, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-white font-bold text-sm">{{ $work->title }}</div>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    {{ $work->start_date ? $work->start_date->format('d/m/Y') : '-' }} 
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-300 text-sm">
                                {{ $work->client->name }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $colors = [
                                        'pending' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
                                        'in_progress' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                        'done' => 'bg-green-500/10 text-green-500 border-green-500/20',
                                        'cancelled' => 'bg-red-500/10 text-red-500 border-red-500/20',
                                    ];
                                    $labels = [
                                        'pending' => 'Pendiente',
                                        'in_progress' => 'En Curso',
                                        'done' => 'Finalizado',
                                        'cancelled' => 'Cancelado',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $colors[$work->status] ?? 'bg-gray-700' }}">
                                    {{ $labels[$work->status] ?? $work->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center text-gray-400 text-sm">
                                {{ $work->hours > 0 ? $work->hours . 'h' : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right text-white font-bold font-mono text-sm">
                                {{ number_format($work->total, 2) }}€
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('works.edit', $work) }}" class="text-blue-400 hover:text-blue-300 font-semibold transition">Editar</a>
                                    <form action="{{ route('works.destroy', $work) }}" method="POST" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 font-semibold transition" onclick="return confirm('¿Borrar este trabajo?')">Borrar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">No hay trabajos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $works->links() }}</div>
    </div>
</x-app-layout>