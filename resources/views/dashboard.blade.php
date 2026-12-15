<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Reportes') }}
        </h2>
    </x-slot>

    @php
        $reportes = [
            [
                'nombre' => 'Requisición de pagos',
                'icono' => 'calendar-days',
                'url' => route('reportes.requisicion-pagos'),
                'estado' => 'enabled',
                'filtros' => ['fecha'],
            ],
            [
                'nombre' => 'Costo directo',
                'icono' => 'document-text',
                'url' => route('reportes.costos-directos'),
                'estado' => 'enabled',
                'filtros' => ['mes', 'anio'],
            ],
            [
                'nombre' => 'Presupuesto',
                'icono' => 'user-group',
                'url' => route('reportes.presupuestos'),
                'estado' => 'enabled',
                'filtros' => ['mes', 'anio'],
            ],
            [
                'nombre' => 'Valor proyecto',
                'icono' => 'trophy',
                'url' => route('reportes.valor-proyecto'),
                'estado' => 'enabled',
                'filtros' => ['fraccionamiento'],
            ],
            [
                'nombre' => 'Fondo de garantia contratista',
                'icono' => 'archive-box',
                'url' => route('reportes.fondo-garantia-contratista'),
                'estado' => 'enabled',
                'filtros' => ['proveedor', 'cc'],
            ],
            [
                'nombre' => 'Programación de pagos contables',
                'icono' => 'arrows-right-left',
                'url' => route('reportes.programacion-pagos'),
                'estado' => 'enabled',
                'filtros' => ['fecha'],
            ],
            [
                'nombre' => 'Anticipo a proveedores',
                'icono' => 'shopping-cart',
                'url' => route('reportes.anticipo-proveedores'),
                'estado' => 'enabled',
                'filtros' => [],
            ],
            [
                'nombre' => 'Diferencia de saldos clientes',
                'icono' => 'users',
                'url' => route('reportes.diferencia-saldos-clientes'),
                'estado' => 'enabled',
                'filtros' => [],
            ],
            [
                'nombre' => 'Reporte de postventa',
                'icono' => 'banknotes',
                'url' => route('reportes.reporte-postventa'),
                'estado' => 'enabled',
                'filtros' => ['mes', 'anio'],
            ],
            [
                'nombre' => 'Otros cargos',
                'icono' => 'banknotes',
                'url' => route('reportes.otros-cargos'),
                'estado' => 'enabled',
                'filtros' => [],
            ],
            [
                'nombre' => 'Componente inflacionario',
                'icono' => 'chart-bar',
                'url' => route('dashboard'),
                'estado' => 'enabled',
                'filtros' => ['mes'],
            ],
            [
                'nombre' => 'Vales de salida',
                'icono' => 'banknotes',
                'url' => route('dashboard'),
                'estado' => 'enabled',
                'filtros' => ['mes'],
            ],
        ];
    @endphp

    <div x-data="{
        mostrarModal: false,
        generando: false,
        reporte: null,

        abrirReporte(datos) {
            this.reporte = datos;
            this.generando = false;

            if (datos.estado === 'disabled') {
                return;
            }

            if (!datos.filtros || datos.filtros.length === 0) {
                window.location.href = datos.url;
                return;
            }

            this.mostrarModal = true;
        }
    }">

        {{-- TARJETAS DE REPORTES --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 mt-5">

            @foreach ($reportes as $index => $reporte)
                <button type="button"
                    @click="abrirReporte({
                        nombre: @js($reporte['nombre']),
                        url: @js($reporte['url'] ?? '#'),
                        estado: @js($reporte['estado']),
                        filtros: @js($reporte['filtros'] ?? [])
                    })"
                    @disabled($reporte['estado'] === 'disabled')
                    class="group flex flex-col items-center justify-center min-h-[160px] p-6
                    bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700
                    rounded-xl shadow-sm transition-all duration-200
                    hover:border-blue-400 hover:shadow-md hover:-translate-y-1
                    disabled:opacity-50 disabled:cursor-not-allowed">

                    <div
                        class="flex items-center justify-center w-14 h-14 mb-4
                            rounded-xl bg-blue-50 dark:bg-blue-900/30
                            text-blue-600 dark:text-blue-400
                            group-hover:bg-blue-100">

                        <x-dynamic-component :component="'heroicon-o-' . $reporte['icono']" class="w-7 h-7" />

                    </div>

                    <span
                        class="text-sm font-semibold text-center
                             text-gray-700 dark:text-gray-200
                             group-hover:text-blue-600">
                        {{ $reporte['nombre'] }}
                    </span>

                </button>
            @endforeach

        </div>

        {{-- MODAL DINÁMICO --}}
        <div x-show="mostrarModal" x-cloak @keydown.escape.window="mostrarModal = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

            <div @click.outside="mostrarModal = false" x-transition
                class="w-full max-w-md rounded-xl bg-white dark:bg-gray-800 shadow-xl p-6">

                {{-- ENCABEZADO --}}
                <div class="flex items-center justify-between mb-6">

                    <h2 class="text-lg font-bold text-gray-800 dark:text-white" x-text="reporte?.nombre">
                    </h2>

                    <button type="button" @click="mostrarModal = false" :disabled="generando"
                        class="text-gray-400 hover:text-gray-600 disabled:opacity-50">
                        ✕
                    </button>

                </div>

                {{-- FORMULARIO --}}
                <form :action="reporte?.url" method="GET"
                    @submit="generando = true; setTimeout(() => { generando = false; mostrarModal = false; }, 1200)">

                    <template x-for="filtro in (reporte?.filtros || [])" :key="filtro">

                        <div class="mb-4">

                            {{-- ETIQUETA --}}
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2"
                                x-text="{
                                    fecha: 'Fecha',
                                    mes: 'Mes',
                                    anio: 'Año',
                                    cuenta: 'Cuenta',
                                    subcuenta: 'Subcuenta'
                                }[filtro] || filtro">
                            </label>

                            <template x-if="filtro === 'fraccionamiento'">
                                <input type="number" name="id" placeholder="Número de fraccionamiento" required
                                    class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                            </template>

                            <template x-if="filtro === 'proveedor'">
                                <input type="number" name="proveedor" required placeholder="Número de proveedor"
                                    class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                            </template>

                            <template x-if="filtro === 'cc'">
                                <input type="number" name="cc" required placeholder="Número de centro de costo"
                                    class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                            </template>

                            <template x-if="filtro === 'fecha'">
                                <input type="date" name="fecha" required
                                    class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                            </template>

                            {{-- MES --}}
                            <template x-if="filtro === 'mes'">
                                <select name="mes" required
                                    class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                                    <option value="">Seleccionar mes</option>
                                    <template
                                        x-for="(nombre, i) in [
                                            'Enero','Febrero','Marzo','Abril',
                                            'Mayo','Junio','Julio','Agosto',
                                            'Septiembre','Octubre','Noviembre','Diciembre'
                                        ]"
                                        :key="i">
                                        <option :value="i + 1" x-text="nombre"></option>
                                    </template>
                                </select>
                            </template>

                            {{-- AÑO --}}
                            <template x-if="filtro === 'anio'">
                                <input type="number" name="anio" value="{{ now()->year }}" min="2000"
                                    max="2100" required
                                    class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                            </template>

                            {{-- CUENTA Y SUBCUENTA --}}
                            <template x-if="filtro === 'cuenta' || filtro === 'subcuenta'">
                                <input type="text" :name="filtro" required
                                    class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                            </template>

                        </div>

                    </template>

                    {{-- BOTONES --}}
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" @click="mostrarModal = false" :disabled="generando"
                            class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 disabled:opacity-50">
                            Cancelar
                        </button>

                        <button type="submit" :disabled="generando"
                            :class="{ 'opacity-50 cursor-not-allowed': generando }"
                            class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 flex items-center justify-center gap-2">
                            <x-heroicon-o-arrow-down-tray x-show="!generando" class="w-5 h-5" />
                            <span x-text="generando ? 'Encolando...' : 'Generar Excel'">Generar Excel</span>
                        </button>
                    </div>
                </form>

            </div>

        </div>

    </div>

    @push('scripts')
        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: '¡Exportación en proceso!',
                        text: @json(session('success')),
                        icon: 'success',
                        confirmButtonText: 'Entendido',
                        confirmButtonColor: '#3085d6'
                    });
                });
            </script>
        @endif
    @endpush

</x-app-layout>
