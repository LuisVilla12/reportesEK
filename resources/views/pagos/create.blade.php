<x-app-layout>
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

        <form action="{{ route('pagos.store') }}" method="POST" class="p-6" x-data="consultarCatalogo()">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-4">
                <!-- Fecha -->
                <div>
                    <label for="fecha" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Fecha
                    </label>
                    <input type="date" name="fecha" id="fecha"
                        value="{{ old('fecha', $fecha ?? now()->format('Y-m-d')) }}" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    @error('fecha')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Tipo de gasto -->
                <div>
                    <label for="clasificacion" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tipo
                    </label>
                    <select name="clasificacion" id="clasificacion" x-model="clasificacion" @change="consultar()"
                        required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option value="">Sin seleccionar</option>
                        <option value="0">Directo</option>
                        <option value="1">Indirecto</option>
                    </select>
                    @error('clasificacion')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>



                <!-- Tipo de movimiento -->
                <div>
                    <label for="tipo_movimiento"
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tipo de movimiento
                    </label>
                    <select name="tipo_movimiento"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option disabled selected>Sin seleccionar</option>
                        <option value="I">Ingreso</option>
                        <option value="E">Egreso</option>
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
                        <option disabled selected>Sin seleccionar</option>
                        <option value="1">Si</option>
                        <option value="0">No</option>
                    </select>
                    @error('presupuesto')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Dirección --}}
                <div>
                    <label for="area" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Dirección
                    </label>

                    <input type="number" name="area" id="area" x-model="area"
                        @input.debounce.400ms="consultar()" required
                        :class="direccionValida === false ?
                            'border-red-500 focus:border-red-500 focus:ring-red-500/20' :
                            'border-gray-300 focus:border-blue-500'"
                        class="w-full rounded-xl border bg-white px-4 py-3 text-sm dark:bg-gray-800 dark:text-white">

                    <p x-show="direccionValida === true" x-text="'✓ ' + direccion" class="mt-1 text-xs text-green-600">
                    </p>

                    <p x-cloak x-show="direccionValida === false" class="mt-1 text-xs text-red-500">
                        ✕ Esta dirección no está registrada.
                    </p>

                    @error('area')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Gasto --}}
                <div>
                    <label for="area_cuenta" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Gasto
                    </label>

                    <input type="number" name="area_cuenta" id="area_cuenta" x-model="areaCuenta"
                        @input.debounce.400ms="consultar()" required
                        :class="gastoValido === false ?
                            'border-red-500 focus:border-red-500 focus:ring-red-500/20' :
                            'border-gray-300 focus:border-blue-500'"
                        class="w-full rounded-xl border bg-white px-4 py-3 text-sm dark:bg-gray-800 dark:text-white">

                    <p x-cloak x-show="gastoValido === true"
                        class="mt-1 flex items-center gap-1 text-xs font-medium text-green-600">


                        <span x-text="gasto"></span>
                    </p>

                    <p x-cloak x-show="  gastoValido === false" class="mt-1 text-xs text-red-500">
                        ✕ Este gasto no está registrado para esta dirección.
                    </p>

                    @error('area_cuenta')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <!-- CC -->
                <div>
                    <label for="cc" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Centro de costo (CC)
                    </label>

                    <input type="number" name="cc" id="cc" x-model="cc"
                        @input.debounce.400ms="consultar()" required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">

                    <p x-show="centro" x-text="centro" class="mt-1 text-xs font-medium text-green-600"></p>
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
                        class="w-full rounded-xl border h-28 border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white"> {{ old('referencia') }}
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
                        <input type="number" name="importe" id="importe" value="{{ old('importe') }}" step="0.01"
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
                class="mt-8 flex justify-between gap-3 border-t border-gray-200 pt-5 dark:border-gray-700 sm:flex-row">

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


    <script>
        function consultarCatalogo() {
            return {
                clasificacion: '{{ old('clasificacion', '') }}',
                area: '{{ old('area', '') }}',
                areaCuenta: '{{ old('area_cuenta', '') }}',
                cc: '{{ old('cc', '') }}',

                direccion: '',
                gasto: '',
                centro: '',

                direccionValida: null,
                gastoValido: null,
                centroValido: null,

                ultimaConsulta: 0,

                async consultar() {
                    this.cargando = false;
                    this.direccion = '';
                    this.gasto = '';
                    this.centro = '';

                    this.direccionValida = null;
                    this.gastoValido = null;
                    this.centroValido = null;

                    if (!this.clasificacion) return;

                    const consulta = ++this.ultimaConsulta;

                    try {
                        const params = new URLSearchParams({
                            clasificacion: this.clasificacion,
                            area: this.area,
                            area_cuenta: this.areaCuenta,
                            cc: this.cc
                        });

                        const response = await fetch(
                            `{{ route('pagos.consultar-catalogo') }}?${params}`
                        );

                        if (!response.ok) return;

                        const data = await response.json();

                        if (consulta !== this.ultimaConsulta) return;

                        this.direccion = data.direccion ?? '';
                        this.gasto = data.gasto ?? '';
                        this.centro = data.centro ?? '';

                        this.direccionValida = data.direccion_valida;
                        this.gastoValido = data.gasto_valido;
                        this.centroValido = data.centro_valido;

                    } catch (error) {
                        console.error('Error consultando catálogo:', error);
                    } finally {
                        if (consulta === this.ultimaConsulta) {
                            this.cargando = false;
                        }
                    }
                },

                init() {
                    if (this.clasificacion) {
                        this.consultar();
                    }
                }
            }
        }
    </script>
</x-app-layout>
