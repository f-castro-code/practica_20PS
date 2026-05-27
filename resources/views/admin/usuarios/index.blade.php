<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Usuarios (ABM)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-4 flex justify-end">
<a href="{{ route('usuarios.create') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-6 rounded-lg border-2 border-blue-900 shadow-lg">
    + Nuevo Usuario
</a>
                </div>

                <table class="min-w-full bg-white border border-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-4 border-b text-left">ID</th>
                            <th class="py-2 px-4 border-b text-left">Nombre</th>
                            <th class="py-2 px-4 border-b text-left">Correo</th>
                            <th class="py-2 px-4 border-b text-left">Rol</th>
                            <th class="py-2 px-4 border-b text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usuarios as $usuario)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 px-4 border-b">{{ $usuario->id }}</td>
                            <td class="py-2 px-4 border-b">{{ $usuario->name }}</td>
                            <td class="py-2 px-4 border-b">{{ $usuario->email }}</td>
                            <td class="py-2 px-4 border-b">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $usuario->role === 'admin' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($usuario->role) }}
                                </span>
                            </td>
                            <td class="py-2 px-4 border-b text-center">
                                <a href="{{ route('usuarios.edit', $usuario->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    Editar
                                </a>
                                
                                <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>