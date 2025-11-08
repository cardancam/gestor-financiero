<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editando la cuenta: ') }} {{ $cuenta->nombre }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('cuenta.update', $cuenta->id) }}">
                        @csrf
                        @method('PUT')
                        <div>
                            <x-input-label for="nombre" :value="__('Nombre de la cuenta')" />
                            <x-text-input id="nombre" class="block mt-1 w-full" type="text" name="nombre" :value="old('nombre', $cuenta->nombre)" required autofocus />
                            <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                        </div>

                        <!-- Saldo -->
                        <div class="mt-4">
                            <x-input-label for="saldo" :value="__('Saldo')" />
                            <x-text-input id="saldo" class="block mt-1 w-full" type="number" name="saldo" :value="old('saldo', $cuenta->saldo)" required step="0.01" />
                            <x-input-error :messages="$errors->get('saldo')" class="mt-2" />
                        </div>

                        <!-- Moneda -->
                        <div class="mt-4">
                            <x-input-label for="moneda" :value="__('Moneda')" />
                            <select id="moneda" name="moneda" class="rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-indigo-500 focus:border-indigo-500 w-full">
                                <option value="COP" {{ (old('moneda', $cuenta->moneda) == 'COP') ? 'selected' : '' }}>COP</option>
                                <option value="USD" {{ (old('moneda', $cuenta->moneda) == 'USD') ? 'selected' : '' }}>USD</option>
                                <option value="EUR" {{ (old('moneda', $cuenta->moneda) == 'EUR') ? 'selected' : '' }}>EUR</option>
                            </select>
                            <x-input-error :messages="$errors->get('moneda')" class="mt-2" />
                        </div>

                        <!-- Descripción -->
                        <div class="mt-4">
                            <x-input-label for="descripcion" :value="__('Descripción (opcional)')" />
                            <textarea id="descripcion" name="descripcion" rows="3" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-indigo-500 focus:border-indigo-500">{{ old('descripcion', $cuenta->descripcion) }}</textarea>
                            <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4 space-x-2">
                            <a href="{{ route('cuenta.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                                {{ __('Cancelar') }}
                            </a>

                            <x-primary-button type="submit" class="ms-3">
                                {{ __('Actualizar cuenta') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>