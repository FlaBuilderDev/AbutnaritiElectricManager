<x-app-layout>
    <div class="py-12 bg-[#0f172a] min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white">Nuevo Presupuesto</h2>
                <a href="{{ route('quotes.index') }}" class="text-gray-400 hover:text-white transition">
                    &larr; Volver
                </a>
            </div>

            <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl p-8">
                
                <form action="{{ route('quotes.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="col-span-1 md:col-span-2">
                            <label for="client_id" class="block text-sm font-medium text-gray-300 mb-1">Cliente *</label>
                            <select name="client_id" id="client_id" required 
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white focus:ring-blue-500 focus:border-blue-500 p-2.5">
                                <option value="" disabled selected>-- Selecciona un cliente --</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                            @error('client_id') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                            
                            <p class="text-xs text-gray-500 mt-2">
                                ¿No encuentras al cliente? 
                                <a href="{{ route('clients.create') }}" class="text-blue-400 hover:underline">Crea uno nuevo aquí</a>.
                            </p>
                        </div>

                        <div class="col-span-1">
                            <label for="date" class="block text-sm font-medium text-gray-300 mb-1">Fecha de Emisión *</label>
                            <input type="date" name="date" id="date" value="{{ date('Y-m-d') }}" required 
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white focus:ring-blue-500 focus:border-blue-500 p-2.5">
                            @error('date') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-1">
                            <label for="status" class="block text-sm font-medium text-gray-300 mb-1">Estado</label>
                            <select name="status" id="status" required 
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white focus:ring-blue-500 focus:border-blue-500 p-2.5">
                                <option value="draft" selected>Borrador</option>
                                <option value="sent">Enviado</option>
                                <option value="accepted">Aceptado</option>
                                <option value="rejected">Rechazado</option>
                            </select>
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-300 mb-1">Notas (Opcional)</label>
                            <textarea name="notes" id="notes" rows="4" 
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white focus:ring-blue-500 focus:border-blue-500 p-2.5"
                                placeholder="Ej: Validez del presupuesto 15 días..."></textarea>
                        </div>

                    </div>

                    <div class="flex items-center justify-end mt-8 gap-4">
                        <a href="{{ route('quotes.index') }}" class="text-gray-400 hover:text-white font-medium transition">
                            Cancelar
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 px-6 rounded-lg shadow-lg hover:shadow-blue-500/30 transition">
                            Crear Presupuesto
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>