<x-app-layout>
    <div class="py-12 bg-[#0f172a] min-h-screen">
        <div class="max-w-xl mx-auto px-4">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white">Editar Usuario</h2>
                <a href="{{ route('users.index') }}" class="text-gray-400 hover:text-white">&larr; Volver</a>
            </div>

            <div class="bg-[#1e293b] rounded-xl border border-gray-700 shadow-xl p-8">
                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Nombre</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Nueva Contraseña (Opcional)</label>
                        <input type="password" name="password" class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500" placeholder="Dejar vacío para no cambiar">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-300 mb-1">Confirmar Nueva Contraseña</label>
                        <input type="password" name="password_confirmation" class="w-full bg-[#0f172a] border border-gray-600 rounded-lg text-white p-2.5 focus:border-blue-500">
                    </div>

                    <button type="submit" class="w-full bg-green-600 hover:bg-green-500 text-white font-bold py-2.5 rounded-lg shadow-lg transition">Actualizar Usuario</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>