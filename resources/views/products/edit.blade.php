<x-app-layout>
    <div class="py-12 bg-[#0f172a] min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white">Editar Producto #{{ $product->id }}</h2>
                <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-white transition">&larr; Volver</a>
            </div>

            <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl p-8">
                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-300 mb-1">Nombre *</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-300 mb-1">Tipo *</label>
                            <select name="type" required
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                                <option value="material" @selected(old('type', $product->type) === 'material')>Material (con control de stock)</option>
                                <option value="servicio" @selected(old('type', $product->type) === 'servicio')>Servicio (sin stock)</option>
                            </select>
                            @error('type') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="col-span-1">
                            <label class="block text-sm font-medium text-gray-300 mb-1">Precio (€) *</label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                        </div>

                        <div class="col-span-1">
                            <label class="block text-sm font-medium text-gray-300 mb-1">SKU</label>
                            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                        </div>

                        <div class="col-span-1">
                            <label class="block text-sm font-medium text-gray-300 mb-1">Stock</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0"
                                class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                        </div>

                        <div class="col-span-1">
                            <label class="block text-sm font-medium text-gray-300 mb-1">Unidad</label>
                            <select name="unit" class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                                @foreach([
                                    'ud' => 'Unidad (ud)', 
                                    'm' => 'Metros (m)', 
                                    'rollo' => 'Rollo', 
                                    'l' => 'Litros (l)', 
                                    'panel' => 'Panel',
                                    'h' => 'Horas (h)', 
                                    'kg' => 'Kilos (kg)', 
                                    'pack' => 'Pack / Caja'
                                ] as $val => $label)
                                    <option value="{{ $val }}" {{ old('unit', $product->unit) == $val ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-300 mb-1">Descripción</label>
                            <textarea name="description" rows="3" class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end mt-8">
                        <button type="submit" class="bg-green-600 hover:bg-green-500 text-white font-bold py-2.5 px-6 rounded-lg shadow-lg transition">
                            Actualizar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>