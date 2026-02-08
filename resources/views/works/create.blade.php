<x-app-layout>
    <div class="py-12 bg-[#0f172a] min-h-screen">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white">Nuevo Trabajo</h2>
                <a href="{{ route('works.index') }}" class="text-gray-400 hover:text-white transition">&larr; Volver</a>
            </div>

            <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl p-8">
                <form action="{{ route('works.store') }}" method="POST">
                    @csrf
                    
                    <div class="space-y-5">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Cliente *</label>
                            <select name="client_id" class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Título del Trabajo *</label>
                            <input type="text" name="title" required placeholder="Ej: Instalación Completa"
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">Fecha Inicio *</label>
                                <input type="date" name="start_date" value="{{ date('Y-m-d') }}" required
                                    class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">Fecha Fin (Opcional)</label>
                                <input type="date" name="end_date"
                                    class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Estado</label>
                            <select name="status" class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                                <option value="pending">⏳ Pendiente</option>
                                <option value="in_progress">🔨 En Curso</option>
                                <option value="done">✅ Finalizado</option>
                                <option value="cancelled">❌ Cancelado</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Presupuesto (Opcional)</label>
                            <select name="quote_id" class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                                <option value="">-- Ninguno --</option>
                                @foreach($quotes as $quote)
                                    <option value="{{ $quote->id }}">
                                        #{{ $quote->number ?? $quote->id }} - {{ $quote->client->name }} ({{ number_format($quote->total, 2) }}€)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Detalles / Notas</label>
                            <textarea name="description" rows="3" class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500"></textarea>
                        </div>

                    </div>

                    <div class="mt-8">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-lg shadow-lg transition">
                            Guardar Trabajo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>