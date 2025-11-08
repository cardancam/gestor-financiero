<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Categorías') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('categoria.create') }}" method="GET" class="inline-block">
                        <x-primary-button class="ms-3">
                            {{ __('Crear categoría') }}
                        </x-primary-button>
                    </form>

                    <div class="mt-6">
                        <div class="sm:rounded-xl table-auto w-full max-w-4xl mx-auto m-8 shadow-md overflow-hidden">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th class="px-4 py-2 text-start">Nombre</th>
                                        <th class="px-4 py-2 text-start">Tipo</th>
                                        <th class="px-4 py-2 text-start">Descripción</th>
                                        <th class="px-4 py-2 text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse ($categoria as $categoria)
                                        <tr class="text-gray-900 dark:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700">
                                            <td class="px-4 py-2">{{ $categoria->nombre }}</td>
                                            <td class="px-4 py-2">{{ $categoria->tipo }}</td>
                                            <td class="px-4 py-2">{{ $categoria->descripcion }}</td>
                                            <td class="px-4 py-2 text-center">
                                                <a href="{{ route('categoria.edit', $categoria->id) }}" class="inline-block text-sm px-3 py-1.5 bg-indigo-500 text-white rounded-md hover:bg-indigo-600 me-2">
                                                    Editar
                                                </a>

                                                <form action="{{ route('categoria.destroy', $categoria->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-block text-sm px-3 py-1.5 bg-yellow-400 text-white rounded-md hover:bg-yellow-500"
                                                        onclick="return confirm('¿Está seguro de eliminar la categoría {{ $categoria->nombre }}?')">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                                                No hay categorías registradas.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>