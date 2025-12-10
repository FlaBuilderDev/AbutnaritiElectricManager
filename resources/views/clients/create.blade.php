<x-app-layout>
    <div class="py-12 bg-[#0f172a] min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white">Nuevo Cliente</h2>
                <a href="{{ route('clients.index') }}" class="text-gray-400 hover:text-white transition">
                    &larr; Volver
                </a>
            </div>

            <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl p-8">
                
                <form action="{{ route('clients.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="col-span-1">
                            <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Nombre / Empresa *</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white focus:ring-blue-500 focus:border-blue-500 p-2.5 @error('name') border-red-500 @enderror"
                                placeholder="Ej: Construcciones Pepe S.L.">
                            @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="col-span-1">
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" 
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white focus:ring-blue-500 focus:border-blue-500 p-2.5 @error('email') border-red-500 @enderror"
                                placeholder="contacto@empresa.com">
                            @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="col-span-1">
                            <label for="phone" class="block text-sm font-medium text-gray-300 mb-1">Teléfono</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" 
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white focus:ring-blue-500 focus:border-blue-500 p-2.5"
                                placeholder="+34 600 000 000">
                        </div>

                        <div class="col-span-1">
                            <label for="tax_id" class="block text-sm font-medium text-gray-300 mb-1">CIF / NIF</label>
                            <input type="text" name="tax_id" id="tax_id" value="{{ old('tax_id') }}" 
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white focus:ring-blue-500 focus:border-blue-500 p-2.5 @error('tax_id') border-red-500 @enderror"
                                placeholder="B-12345678">
                            
                            @error('tax_id') 
                                <p class="text-red-400 text-xs mt-1 font-bold">⚠️ {{ $message }}</p> 
                            @enderror
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-300 mb-1">Dirección</label>
                            <input type="text" name="address" id="address" value="{{ old('address') }}" 
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white focus:ring-blue-500 focus:border-blue-500 p-2.5"
                                placeholder="Calle Principal 123, Madrid">
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-300 mb-1">Notas Internas</label>
                            <textarea name="notes" id="notes" rows="3" 
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white focus:ring-blue-500 focus:border-blue-500 p-2.5"
                                placeholder="Detalles extra sobre el cliente...">{{ old('notes') }}</textarea>
                        </div>

                    </div>

                    <div class="flex items-center justify-end mt-8 gap-4">
                        <a href="{{ route('clients.index') }}" class="text-gray-400 hover:text-white font-medium transition">
                            Cancelar
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 px-6 rounded-lg shadow-lg hover:shadow-blue-500/30 transition">
                            Guardar Cliente
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>