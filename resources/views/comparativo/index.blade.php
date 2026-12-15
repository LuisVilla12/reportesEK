<x-app-layout>

    <form action="{{ route('comparativo.index', $tipo) }}" method="GET" class="my-5">

        <div class="flex flex-col gap-3 lg:flex-row">

            <!-- Búsqueda de texto -->
            <div class="relative flex-1">
                <input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar"
                    class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-4 pr-4 text-sm text-gray-800 outline-none focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>


            <!-- Botón buscar -->
            <button type="submit"
                class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                <i class="bi bi-search mr-1"></i>
                Buscar
            </button>

            <!-- Limpiar -->
            @if ($buscar)
                <a href="{{ route('comparativo.index', $tipo) }}"
                    class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                    Limpiar
                </a>
            @endif

        </div>
    </form>


    <div
        class="overflow-hidden mt-4 rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">

        <div
            class="flex flex-col gap-2 border-b border-gray-200 px-5 py-4 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">
                    Comparativo {{ $tipo == 0 ? 'directos' : 'indirectos' }}
                </h2>
            </div>

            <span
                class="w-fit rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                {{ $comparativos->total() }} registros
            </span>
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
                <thead class="bg-gray-50 text-xs uppercase text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-4 text-center">Dirección</th>
                        <th class="px-4 py-4 text-center">Area</th>
                        <th class="px-4 py-4 text-center">Clave</th>
                        <th class="px-4 py-4 text-center">Descripcion</th>
                        <th class="px-4 py-4 text-center">Presupuesto actual</th>
                        <th class="px-4 py-4 text-center">Gasto actual</th>
                        <th class="px-4 py-4 text-center">Acción</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                    @forelse ($comparativos as $comparativo)
                        <tr class="transition-colors hover:bg-gray-50 dark:hover:bg-gray-800/70">
                            <td class="px-4 py-4 text-center">
                                {{ $comparativo->n1 }}
                            </td>
                            <td class="px-4 py-4 text-center">
                                {{ $comparativo->n2 }}
                            </td>
                             <td class="px-4 py-4 text-center">
                                {{ $comparativo->n1."-".$comparativo->n2 }}
                            </td>

                            <td class="whitespace-nowrap text-center px-4 py-4 font-medium text-gray-800 dark:text-white">
                                {{ $comparativo->descripcion }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-center font-medium text-gray-800 dark:text-white">
                                ${{ number_format($comparativo->PRESUPUESTO_ACTUAL ?? 0, 2, '.', ',') }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-center font-medium text-gray-800 dark:text-white">
                                ${{ number_format($comparativo->GASTO_ACTUAL ?? 0, 2, '.', ',') }}
                            </td>
                            <td
                                class="flex justify-center items-center px-4 py-4 font-medium text-gray-800 dark:text-white">
                                <button type="button" onclick="abrirModalMeses(this)"
                                    data-titulo="{{ '(' . $comparativo->n1 . '-' . $comparativo->n2 . ') ' . $comparativo->descripcion ?? 'Detalle mensual' }}"
                                    data-mes1="{{ $comparativo->PRESUPUESTO_ANTERIOR }}" data-mes2="{{ $comparativo->GASTO_ANTERIOR }}"
                                    data-mes3="{{ $comparativo->DIFERENCIA_ANTERIOR }}" data-mes4="{{ $comparativo->PORCENTAJE_ANTERIOR }}"
                                    data-mes5="{{ $comparativo->PRESUPUESTO_ACTUAL }}" data-mes6="{{ $comparativo->GASTO_ACTUAL }}"
                                    data-mes7="{{ $comparativo->DIFERENCIA_ACTUAL }}" data-mes8="{{ $comparativo->PORCENTAJE_ACTUAL }}" data-mes9="{{ $comparativo->PRESUPUESTO_ACOMULADO }}"
                                    data-mes10="{{ $comparativo->GASTO_ACOMULADO }}" data-mes11="{{ $comparativo->DIFERENCIA_ACOMULADO }}"
                                    data-mes12="{{ $comparativo->PORCENTAJE_ACOMULADO }}"
                                    class="p-1.5 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition cursor-pointer"
                                    title="Ver 12 meses">
                                    <x-heroicon-o-eye class="w-7 h-7" />
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-12 text-center">
                                <p class="font-medium text-gray-500 dark:text-gray-400">
                                    No hay registros disponibles
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div id="modalMeses" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
            onclick="if (event.target === this) cerrarModalMeses()">
            <div
                class="w-full max-w-6xl rounded-xl bg-white dark:bg-gray-800 shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <!-- Encabezado -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 id="modalMesesTitulo" class="text-lg font-bold text-gray-900 dark:text-white">
                        Detalle por mes
                    </h3>
                    <button type="button" onclick="cerrarModalMeses()"
                        class="text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white text-xl font-bold px-2">
                        &times;
                    </button>
                </div>

                <div class="p-6 overflow-x-auto">
                    <!-- Primera Tabla -->
                    <table class="w-full table-fixed text-sm text-left border border-gray-200 dark:border-gray-700">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-xs">
                            <tr>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Presupuesto anterior</th>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Gasto anterior</th>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Diferencia anterior</th>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Porcentaje anterior</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-800 dark:text-white">
                            <tr>
                                <td id="celda-mes1" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes2" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes3" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes4" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Segunda Tabla -->
                    <table
                        class="mt-5 w-full table-fixed text-sm text-left border border-gray-200 dark:border-gray-700">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-xs">
                            <tr>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Presupuesto Actual</th>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Gasto Actual</th>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Diferencia actual</th>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Porcentaje actual</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-800 dark:text-white">
                            <tr>
                                <td id="celda-mes5" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes6" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes7" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes8" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap"></td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="mt-5 w-full table-fixed text-sm text-left border border-gray-200 dark:border-gray-700">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-xs">
                            <tr>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Presupuesto acomulado</th>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Gasto acomulado</th>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Diferencia acomulada</th>
                                <th class="w-1/4 px-3 py-2 border-r dark:border-gray-600">Porcentaje acomulado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-800 dark:text-white">
                            <tr>
                                <td id="celda-mes9" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes10" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes11" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes12" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>

                <!-- Pie -->
                <div
                    class="flex justify-end px-6 py-3 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" onclick="cerrarModalMeses()"
                        class="px-4 py-2 rounded-lg bg-gray-800 text-white hover:bg-gray-700 dark:bg-gray-600 dark:hover:bg-gray-500 text-sm font-medium">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>

        <!-- Paginación -->
        <div
            class="flex flex-col gap-4 border-t border-gray-200 px-5 py-4 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between">

            <p class="text-sm text-gray-500 dark:text-gray-400">
                Mostrando
                <span class="font-semibold text-gray-800 dark:text-white">
                    {{ $comparativos->firstItem() ?? 0 }} - {{ $comparativos->lastItem() ?? 0 }}
                </span>
                de
                <span class="font-semibold text-gray-800 dark:text-white">
                    {{ $comparativos->total() }}
                </span>
                registros
            </p>

            <div class="text-sm">
                {{ $comparativos->onEachSide(1)->links() }}
            </div>

        </div>

    </div>

    <script>
        function formatearMonto(valor) {
            const numero = parseFloat(valor);
            if (isNaN(numero)) return '0.00';

            return new Intl.NumberFormat('es-MX', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(numero);
        }

        function abrirModalMeses(boton) {
            const modal = document.getElementById('modalMeses');
            document.getElementById('modalMesesTitulo').textContent = boton.dataset.titulo || 'Detalle por mes';

            for (let i = 1; i <= 12; i++) {
                const raw = boton.dataset[`mes${i}`];
                document.getElementById(`celda-mes${i}`).textContent = formatearMonto(raw);
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function cerrarModalMeses() {
            const modal = document.getElementById('modalMeses');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</x-app-layout>
