<x-app-layout>
    <div class="py-12 bg-[#0f172a] min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-white flex items-center gap-3">
                        <span class="text-blue-500">#{{ str_pad($work->order_id ?? $work->id, 3, '0', STR_PAD_LEFT) }}</span>
                        {{ $work->title }}
                    </h2>
                    <p class="text-gray-400 mt-1">Ficha de detalle del trabajo</p>
                </div>
                
                <div class="flex gap-3">
                    <a href="{{ route('works.index') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition border border-gray-600">
                        &larr; Volver
                    </a>
                    <a href="{{ route('works.edit', $work) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg transition shadow-lg shadow-blue-900/20 font-bold">
                        ✏️ Editar
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-6">
                    
                    <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl p-6">
                        <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                            📄 Descripción del Trabajo
                        </h3>
                        <div class="prose prose-invert max-w-none text-gray-300 text-sm leading-relaxed whitespace-pre-wrap bg-[#0f172a]/50 p-4 rounded-lg border border-gray-700/50">
                            {{ $work->description ?: 'No hay una descripción detallada para este trabajo.' }}
                        </div>
                    </div>

                    <div class="bg-[#1e293b] rounded-xl border border-yellow-700/30 shadow-xl p-6 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-10">
                            <svg class="w-16 h-16 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-yellow-500 mb-4 flex items-center gap-2">
                            🔒 Notas Internas (Privado)
                        </h3>
                        <div class="text-gray-400 text-sm italic whitespace-pre-wrap">
                            {{ $work->notes ?: 'Sin notas internas registradas.' }}
                        </div>
                    </div>

                </div>

                <div class="space-y-6">
                    
                    <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl p-6">
                        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-gray-700 pb-2">
                            Datos del Proyecto
                        </h3>

                        <div class="space-y-4">
                            <div>
                                <label class="text-xs text-gray-500 block mb-1">Estado actual</label>
                                @php
                                    $colors = [
                                        'pending' => 'bg-yellow-900/50 text-yellow-300 border-yellow-700',
                                        'in_progress' => 'bg-blue-900/50 text-blue-300 border-blue-700',
                                        'done' => 'bg-green-900/50 text-green-300 border-green-700',
                                        'cancelled' => 'bg-red-900/50 text-red-300 border-red-700',
                                    ];
                                    $labels = [
                                        'pending' => '⏳ Pendiente',
                                        'in_progress' => '🔨 En Curso',
                                        'done' => '✅ Finalizado',
                                        'cancelled' => '❌ Cancelado',
                                    ];
                                @endphp
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-bold border {{ $colors[$work->status] ?? 'bg-gray-700' }}">
                                    {{ $labels[$work->status] ?? ucfirst($work->status) }}
                                </span>
                            </div>

                            <div>
                                <label class="text-xs text-gray-500 block mb-1">Cliente</label>
                                <div class="text-white font-medium flex items-center gap-2">
                                    <div class="p-1.5 bg-blue-900/30 rounded text-blue-400">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                    </div>
                                    {{ $work->client->name }}
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs text-gray-500 block mb-1">Inicio</label>
                                    <div class="text-gray-300 font-mono text-sm">
                                        {{ $work->start_date ? $work->start_date->format('d/m/Y') : '-' }}
                                    </div>
                                </div>
                                <div>
                                    <label class="text-xs text-gray-500 block mb-1">Fin</label>
                                    <div class="text-gray-300 font-mono text-sm">
                                        {{ $work->end_date ? $work->end_date->format('d/m/Y') : '-' }}
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="text-xs text-gray-500 block mb-1">Presupuesto</label>
                                @if($work->quote)
                                    <a href="{{ route('quotes.edit', $work->quote) }}" class="text-blue-400 hover:text-blue-300 text-sm hover:underline flex items-center gap-1">
                                        <span>📄</span> #{{ str_pad($work->quote->number ?? $work->quote->id, 4, '0', STR_PAD_LEFT) }}
                                    </a>
                                @else
                                    <span class="text-gray-500 text-sm italic">No vinculado</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl p-6">
                        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-gray-700 pb-2">
                            Balance Económico
                        </h3>
                        
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-gray-400 text-sm">Horas registradas</span>
                            <span class="text-white font-bold font-mono">{{ number_format($work->hours, 2) }} h</span>
                        </div>

                        <div class="pt-4 border-t border-gray-700 flex justify-between items-center">
                            <span class="text-gray-300 font-bold">TOTAL</span>
                            <span class="text-2xl font-bold text-green-400 font-mono">
                                {{ number_format($work->total, 2) }}€
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>