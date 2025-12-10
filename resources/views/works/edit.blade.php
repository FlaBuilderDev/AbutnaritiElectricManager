<x-app-layout>
    <div class="py-12 bg-[#0f172a] min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-white">Editar Trabajo</h2>
                    <p class="text-sm text-gray-400">#{{ str_pad($work->order_id ?? $work->id, 3, '0', STR_PAD_LEFT) }}</p>
                </div>
                <a href="{{ route('works.index') }}" class="text-gray-400 hover:text-white transition flex items-center gap-2">
                    <span>&larr;</span> Volver
                </a>
            </div>

            <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl p-8">
                <form action="{{ route('works.update', $work) }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="space-y-5">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Cliente</label>
                            <select name="client_id" class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ $work->client_id == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Título del Trabajo</label>
                            <input type="text" name="title" value="{{ old('title', $work->title) }}" required 
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">Fecha Inicio</label>
                                <input type="date" name="start_date" value="{{ $work->start_date ? $work->start_date->format('Y-m-d') : '' }}" required
                                    class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">Fecha Fin</label>
                                <input type="date" name="end_date" value="{{ $work->end_date ? $work->end_date->format('Y-m-d') : '' }}"
                                    class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Estado</label>
                            <select name="status" class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                                <option value="pending" {{ $work->status == 'pending' ? 'selected' : '' }}>⏳ Pendiente</option>
                                <option value="in progress" {{ $work->status == 'in progress' ? 'selected' : '' }}>🔨 En Curso</option>
                                <option value="done" {{ $work->status == 'done' ? 'selected' : '' }}>✅ Finalizado</option>
                                <option value="cancelled" {{ $work->status == 'cancelled' ? 'selected' : '' }}>❌ Cancelado</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4 p-4 bg-[#0f172a]/50 rounded-lg border border-gray-700/50">
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1">Horas</label>
                                <input type="number" name="hours" step="0.5" value="{{ old('hours', $work->hours) }}" min="0"
                                    class="w-full bg-[#1e293b] border border-gray-600 rounded-lg text-white p-2 focus:border-blue-500 text-center">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1">Total (€)</label>
                                <input type="number" name="total" step="0.01" value="{{ old('total', $work->total) }}" min="0"
                                    class="w-full bg-[#1e293b] border border-gray-600 rounded-lg text-white p-2 focus:border-blue-500 text-right font-bold text-green-400">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Descripción</label>
                            <textarea name="description" rows="3" class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">{{ old('description', $work->description) }}</textarea>
                        </div>

                    </div>

                    <div class="mt-8">
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-500 text-white font-bold py-3 rounded-lg shadow-lg transition transform hover:scale-[1.02]">
                            Actualizar Trabajo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>