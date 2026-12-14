
<x-app-layout>

    <div class="mt-4 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">

        <!-- Encabezado -->
        <div class="border-b border-gray-200 px-6 py-5 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                Registrar movimiento
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Registra un movimiento y valida su clasificación presupuestal.
            </p>
        </div>

        <form
            action="{{ route('movimientos.store', $tipo) }}"
            method="POST"
            class="p-6"
            x-data="consultarCatalogo()"
            x-init="init()"
        >
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">

                <!-- Fecha -->
                <div>
                    <label for="fecha" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Fecha
                    </label>

                    <input
                        type="date"
                        name="fecha"
                        id="fecha"
                        value="{{ old('fecha') }}"
                        required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    >

                    @error('fecha')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Dirección -->
                <div>
                    <label for="area" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Dirección
                    </label>

                    <input
                        type="number"
                        name="area"
                        id="area"
                        x-model="area"
                        @input.debounce.400ms="consultar()"
                        required
                        :class="direccionValida === false
                            ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20'
                            : direccionValida === true
                                ? 'border-green-500 focus:border-green-500 focus:ring-green-500/20'
                                : 'border-gray-300 focus:border-blue-500'"
                        class="w-full rounded-xl border bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:ring-2 dark:bg-gray-800 dark:text-white"
                    >

                    <p
                        x-cloak
                        x-show="direccionValida === true"
                        class="mt-1 text-xs text-green-600"
                    >
                        ✓ Dirección registrada: <span x-text="direccion"></span>
                    </p>

                    <p
                        x-cloak
                        x-show="!cargando && direccionValida === false"
                        class="mt-1 text-xs text-red-500"
                    >
                        ✕ Esta dirección no está registrada.
                    </p>

                    @error('area')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gasto -->
                <div>
                    <label for="area_cuenta" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Gasto
                    </label>

                    <input
                        type="number"
                        name="area_cuenta"
                        id="area_cuenta"
                        x-model="areaCuenta"
                        @input.debounce.400ms="consultar()"
                        required
                        :class="gastoValido === false
                            ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20'
                            : gastoValido === true
                                ? 'border-green-500 focus:border-green-500 focus:ring-green-500/20'
                                : 'border-gray-300 focus:border-blue-500'"
                        class="w-full rounded-xl border bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:ring-2 dark:bg-gray-800 dark:text-white"
                    >

                    <!-- Nombre del gasto del catálogo -->
                    <p
                        x-cloak
                        x-show="gastoValido === true"
                        class="mt-1 text-xs font-medium text-green-600"
                    >
                        ✓ <span x-text="gasto"></span>
                    </p>

                    <p
                        x-cloak
                        x-show="!cargando && gastoValido === false"
                        class="mt-1 text-xs text-red-500"
                    >
                        ✕ Este gasto no está registrado para esta dirección.
                    </p>

                    @error('area_cuenta')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Referencia / Concepto -->
                <div class="col-span-1 md:col-span-2 lg:col-span-3">
                    <label for="referencia" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Concepto / Referencia
                    </label>

                    <textarea
                        name="referencia"
                        id="referencia"
                        x-model="referencia"
                        required
                        placeholder="Escribe aquí la referencia o descripción del movimiento..."
                        class="h-28 w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    ></textarea>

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

                        <input
                            type="number"
                            name="importe"
                            id="importe"
                            value="{{ old('importe') }}"
                            step="0.01"
                            min="0"
                            required
                            class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-8 pr-4 text-sm text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >
                    </div>

                    @error('importe')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Indicador de consulta -->
            <div x-cloak x-show="cargando" class="mt-4 text-sm text-blue-600">
                <span class="animate-pulse">Consultando catálogo...</span>
            </div>

            <!-- Botones -->
            <div class="mt-8 flex flex-col-reverse justify-end gap-3 border-t border-gray-200 pt-5 dark:border-gray-700 sm:flex-row">

                <a
                    href="{{ route('movimientos.index', ['tipo' => $tipo]) }}"
                    class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    :disabled="cargando || direccionValida !== true || gastoValido !== true"
                    class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:ring-4 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Guardar Movimiento
                </button>

            </div>

        </form>
    </div>

    <script>
        function consultarCatalogo() {
            return {
                tipo: @json($tipo),

                area: @json(old('area', '')),
                areaCuenta: @json(old('area_cuenta', '')),

                direccion: '',
                gasto: '',

                // El usuario escribe libremente su referencia
                referencia: @json(old('referencia', '')),

                direccionValida: null,
                gastoValido: null,

                cargando: false,
                ultimaConsulta: 0,
                controlador: null,

                async consultar() {

                    const consulta = ++this.ultimaConsulta;

                    if (this.controlador) {
                        this.controlador.abort();
                    }

                    this.direccion = '';
                    this.gasto = '';

                    this.direccionValida = null;
                    this.gastoValido = null;

                    if (!this.area || !this.areaCuenta) {
                        this.cargando = false;
                        return;
                    }

                    this.cargando = true;
                    this.controlador = new AbortController();

                    try {
                        const params = new URLSearchParams({
                            area: this.area,
                            area_cuenta: this.areaCuenta
                        });

                        const response = await fetch(
                            `{{ route('movimientos.validarCatalogo', ['tipo' => $tipo]) }}?${params}`,
                            {
                                signal: this.controlador.signal
                            }
                        );

                        if (!response.ok) {
                            throw new Error('Error al consultar catálogo');
                        }

                        const data = await response.json();

                        if (consulta !== this.ultimaConsulta) return;

                        this.direccion = data.direccion ?? '';
                        this.gasto = data.gasto ?? '';

                        this.direccionValida = data.direccion_valida;
                        this.gastoValido = data.gasto_valido;

                    } catch (error) {
                        if (error.name !== 'AbortError') {
                            console.error('Error consultando catálogo:', error);

                            this.direccionValida = false;
                            this.gastoValido = false;
                        }
                    } finally {
                        if (consulta === this.ultimaConsulta) {
                            this.cargando = false;
                        }
                    }
                },

                init() {
                    if (this.area && this.areaCuenta) {
                        this.consultar();
                    }
                }
            }
        }
    </script>

</x-app-layout>
