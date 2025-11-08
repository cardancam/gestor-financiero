<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Bienvenido a tu gestor de gastos!') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("Te logueaste correctamente!") }} <br><br>
                    {{ __("Desde aqui podras gestionar todos tus gastos e ingresos de manera facil y rapida.") }} <br>
                    {{ __("Utiliza el menu de navegacion para acceder a las diferentes secciones.") }} <br>
                    <div class="flex items-center mt-4">
                        <form action="{{ route('cuenta.index') }}" method="GET">
                            <x-primary-button class="ms-3">
                               {{ __('Tus Cuentas') }}
                            </x-primary-button>
                        </form>
                        <form action="{{ route('categoria.index') }}" method="GET">
                            <x-primary-button class="ms-3">
                               {{ __('Tus Categorias') }}
                            </x-primary-button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
