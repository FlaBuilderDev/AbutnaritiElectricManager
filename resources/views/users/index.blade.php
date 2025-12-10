<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        <div class="bg-[#1e293b] border border-gray-700 rounded-xl shadow-lg p-6 mb-6 flex justify-between items-center">
            <h2 class="font-bold text-2xl text-white tracking-wide">Gestión de Usuarios</h2>
            <a href="{{ route('users.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded-lg transition shadow-lg shadow-blue-900/20">+ Nuevo Usuario</a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        @if (session('success'))
            <div class="bg-green-900/50 border border-green-700 text-green-100 px-4 py-3 rounded-lg relative mb-6">✅ {{ session('success') }}</div>
        @endif
        
        @if ($errors->any())
            <div class="bg-red-900/50 border border-red-700 text-red-100 px-4 py-3 rounded-lg relative mb-6">⚠️ {{ $errors->first() }}</div>
        @endif

        <div class="bg-[#1e293b] overflow-hidden shadow-xl sm:rounded-xl border border-gray-700">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-[#0f172a]">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase">Nombre</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase">Email</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase">Fecha Alta</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-[#1e293b] divide-y divide-gray-700">
                    @foreach ($users as $user)
                        <tr class="hover:bg-gray-800/50 transition">
                            <td class="px-6 py-4 text-white font-bold">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-gray-300">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-center text-gray-500 text-sm">{{ $user->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <a href="{{ route('users.edit', $user) }}" class="text-blue-400 hover:text-blue-300 mr-3">Editar</a>
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('¿Seguro que quieres eliminar este usuario?')">Borrar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>