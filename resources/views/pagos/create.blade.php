<x-app-layout>
    {{-- Formulario de registro de pago --}}

    <div
        class="mt-4 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">

        <!-- Encabezado -->
        <div class="border-b border-gray-200 px-6 py-5 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                Registrar pago
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Ingresa la información correspondiente al movimiento.
            </p>
        </div>

        @if (session('success'))
            <script>
                notyf.success(@json(session('success')));
            </script>
        @endif

        @if (session('error'))
            <script>
                notyf.error(@json(session('error')));
            </script>
        @endif

        <form action="{{ route('pagos.store') }}" method="POST" class="p-6">
            @csrf

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Fecha -->
                <div>
                    <label for="fecha" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Fecha
                    </label>
                    <input type="date" name="fecha" id="fecha" value="{{ old('fecha') }}" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    @error('fecha')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Tipo de gasto -->
                <div>
                    <label for="p1" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tipo de gasto
                    </label>
                    <select name="p1"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option disabled selected>Sin seleccionar</option>
                        <option value="0">Directo</option>
                        <option value="1">Indirecto</option>
                    </select>
                    @error('p1')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tipo de movimiento -->
                <div>
                    <label for="p2" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tipo de movimiento
                    </label>
                    <select name="p2"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option disabled selected>Sin seleccionar</option>
                        <option value="0">Ingreso</option>
                        <option value="1">Egreso</option>
                    </select>
                    @error('p2')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Dirección -->
                <div>
                    <label for="direccion" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Dirección
                    </label>
                    <input type="int" name="direccion" id="direccion" value="{{ old('direccion') }}" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    @error('direccion')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CC -->
                <div>
                    <label for="cc" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Centro de costo (CC)
                    </label>
                    <input type="int" name="cc" id="cc" value="{{ old('cc') }}" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    @error('cc')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="numero" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Número
                    </label>
                    <input type="text" name="numero" id="numero" value="{{ old('numero') }}" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    @error('numero')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Referencia -->
                <div class="col-span-2">
                    <label for="referencia" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Concepto:
                    </label>
                    <textarea name="referencia" required
                        class="w-full rounded-xl border h-28 border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white"> {{ old('referencia') }}
                </textarea>

                    @error('referencia')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                {{-- <!-- Clave -->
            <div>
                <label for="clave" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Clave
                </label>
                <input type="text" name="clave" id="clave"
                    value="{{ old('clave') }}" required
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                @error('clave')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div> --}}

                <!-- Importe -->
                <div>
                    <label for="importe" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Importe
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                        <input type="number" name="importe" id="importe" value="{{ old('importe') }}" step="0.01"
                            min="0" required
                            class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-8 pr-4 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    </div>
                    @error('importe')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>



                <!-- Póliza -->
                {{-- <div>
                <label for="poliza" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Póliza
                </label>
                <input type="text" name="poliza" id="poliza"
                    value="{{ old('poliza') }}"
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                @error('poliza')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div> --}}

            </div>

            <!-- Botones -->
            <div
                class="mt-8 flex flex-col-reverse justify-end gap-3 border-t border-gray-200 pt-5 dark:border-gray-700 sm:flex-row">

                <a href="{{ route('pagos.index') }}"
                    class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                    Cancelar
                </a>

                <button type="submit"
                    class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:ring-4 focus:ring-blue-500/20">
                    Guardar pago
                </button>

            </div>

        </form>
    </div>



</x-app-layout>
