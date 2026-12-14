<x-app-layout>
    <div
        class="mt-4 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">

        <!-- Encabezado -->
        <div class="border-b border-gray-200 px-6 py-5 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                Editar un pago
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Ingresa la información correspondiente al movimiento.
            </p>
        </div>

        <form action="{{ route('pagos.update',$gasto) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-4">
                <!-- Fecha -->
                <div>
                    <label for="fecha" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Fecha
                    </label>
                    <input type="date" name="fecha" id="fecha" value="{{ $gasto->fecha }}" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    @error('fecha')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Tipo de gasto -->
                <div>
                    <label for="clasificacion" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Clasificación
                    </label>
                    <select name="clasificacion"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option {{ $gasto->clasificacion==0?'selected':'' }} value="0">Directo</option>
                        <option {{ $gasto->clasificacion==1?'selected':'' }} value="1">Indirecto</option>
                    </select>
                    @error('clasificacion')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tipo de movimiento -->
                <div>
                    <label for="tipo_movimiento" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tipo de movimiento
                    </label>
                    <select name="tipo_movimiento"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option {{ $gasto->tipo_movimiento=='I'?'selected':'' }} value="I">Ingreso</option>
                        <option {{ $gasto->tipo_movimiento=='E'?'selected':'' }}  value="E">Egreso</option>
                    </select>
                    @error('tipo_movimiento')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="presupuesto" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Presupuesto
                    </label>
                    <select name="presupuesto"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option {{ $gasto->presupuesto==1?'selected':'' }} value="1">Si</option>
                        <option {{ $gasto->presupuesto==0?'selected':'' }} value="0">No</option>
                    </select>
                    @error('presupuesto')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Area -->
                <div>
                    <label for="area" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Dirección
                    </label>
                    <input type="int" name="area" id="area" value="{{$gasto->area }}" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    @error('area')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="area_cuenta" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Gasto
                    </label>
                    <input type="text" name="area_cuenta" id="area_cuenta" value="{{ $gasto->area_cuenta }}" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    @error('area_cuenta')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <!-- CC -->
                <div>
                    <label for="cc" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Centro de costo (CC)
                    </label>
                    <input type="int" name="cc" id="cc" value="{{ $gasto->cc }}" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    @error('cc')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Referencia -->
                <div class="col-span-3">
                    <label for="referencia" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Concepto:
                    </label>
                    <textarea name="referencia" required
                        class="w-full rounded-xl border h-28 border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white"> {{ $gasto->referencia }}
                </textarea>

                    @error('referencia')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>


                <!-- Importe -->
                <div>
                    <label for="importe" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Importe
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                        <input type="number" name="importe" id="importe" value="{{$gasto->importe }}" step="0.01"
                            min="0" required
                            class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-8 pr-4 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    </div>
                    @error('importe')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>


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
                    Actualizar pago
                </button>

            </div>

        </form>
    </div>



</x-app-layout>
