<x-app-layout>
    <div class="py-12 bg-[#0f172a] min-h-screen">
        <div class="max-w-xl mx-auto px-4">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white">Nuevo Usuario</h2>
                <a href="{{ route('users.index') }}" class="text-gray-400 hover:text-white">&larr; Volver</a>
            </div>

            <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl p-8">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Nombre</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                        @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                        @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Contraseña</label>
                        <input type="password" name="password" required class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                        @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Confirmar Contraseña</label>
                        <input type="password" name="password_confirmation" required class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 rounded-lg shadow-lg transition">Crear Usuario</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>