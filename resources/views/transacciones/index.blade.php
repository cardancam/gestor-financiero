<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Transacciones') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('transaccion.create') }}" method="GET" class="inline-block">
                        <x-primary-button class="ms-3">
                            {{ __('Crear transacción') }}
                        </x-primary-button>
                    </form>

                    <div class="mt-6">
                        <div class="sm:rounded-xl table-auto w-full max-w-4xl mx-auto m-8 shadow-md overflow-hidden">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th class="px-4 py-2 text-start">Fecha</th>
                                        <th class="px-4 py-2 text-start">Descripción</th>
                                        <th class="px-4 py-2 text-start">Tipo</th>
                                        <th class="px-4 py-2 text-end">Monto</th>
                                        <th class="px-4 py-2 text-start">Categoría</th>
                                        <th class="px-4 py-2 text-start">Cuenta</th>
                                    </tr>
                                </thead>

                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse ($transaccion as $transaccion)
                                        <tr class="text-gray-900 dark:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700">
                                            <td class="px-4 py-2">{{ optional($transaccion->created_at)->format('d/m/Y') ?? ($transaccion->fecha ?? '') }}</td>
                                            <td class="px-4 py-2">{{ $transaccion->descripcion }}</td>
                                            <td class="px-4 py-2">{{ $transaccion->tipo }}</td>
                                            <td class="px-4 py-2 text-end">{{ number_format($transaccion->monto, 2, ',', '.') }}</td>
                                            <td class="px-4 py-2">{{ optional($transaccion->categoria)->nombre ?? ($transaccion->categoria_id ?? '') }}</td>
                                            <td class="px-4 py-2">{{ optional($transaccion->cuenta)->nombre ?? ($transaccion->cuenta_id ?? '') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                                                No hay transacciones registradas.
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

