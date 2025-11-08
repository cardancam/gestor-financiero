<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Crear nueva transacción') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('transaccion.store') }}">
                        @csrf

                        <!-- Cuenta -->
                        <div>
                            <x-input-label for="cuenta_id" :value="__('Cuenta')" />
                            <select id="cuenta_id" name="cuenta_id" class="rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-indigo-500 focus:border-indigo-500 w-full" required>
                                <option value="">Seleccione una cuenta</option>
                                @foreach($cuentas as $cuenta)
                                    <option value="{{ $cuenta->id }}" {{ old('cuenta_id') == $cuenta->id ? 'selected' : '' }}>
                                        {{ $cuenta->nombre }} ({{ $cuenta->moneda }} {{ number_format($cuenta->saldo, 2, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('cuenta_id')" class="mt-2" />
                        </div>

                        <!-- Categoría -->
                        <div class="mt-4">
                            <x-input-label for="categoria_id" :value="__('Categoría')" />
                            <select id="categoria_id" name="categoria_id" class="rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-indigo-500 focus:border-indigo-500 w-full" required>
                                <option value="">{{ __('Seleccione una categoría') }}</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }} ({{ ucfirst($categoria->tipo) }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('categoria_id')" class="mt-2" />
                        </div>

                        <!-- Monto -->
                        <div class="mt-4">
                            <x-input-label for="monto" :value="__('Monto')" />
                            <x-text-input id="monto" class="block mt-1 w-full" type="number" name="monto" :value="old('monto')" required step="0.01" min="0.01" />
                            <x-input-error :messages="$errors->get('monto')" class="mt-2" />
                        </div>

                        <!-- Descripción -->
                        <div class="mt-4">
                            <x-input-label for="descripcion" :value="__('Descripción (opcional)')" />
                            <textarea id="descripcion" name="descripcion" rows="3" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-sm text-gray-700 dark:text-gray-200 focus:ring-indigo-500 focus:border-indigo-500">{{ old('descripcion') }}</textarea>
                            <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
                        </div>

                        <!-- Fecha -->
                        <div class="mt-4">
                            <x-input-label for="fecha" :value="__('Fecha')" />
                            <x-text-input id="fecha" class="block mt-1 w-full" type="date" name="fecha" :value="old('fecha', date('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('fecha')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('transaccion.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                                {{ __('Cancelar') }}
                            </a>

                            <x-primary-button type="submit" class="ms-3">
                                {{ __('Crear transacción') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>