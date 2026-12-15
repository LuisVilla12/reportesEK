<x-app-layout>

    <form action="{{ route('presupuesto.index', $tipo) }}" method="GET" class="my-5">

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
                <a href="{{ route('presupuesto.index', $tipo) }}"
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
                    Presupuesto {{ $tipo == 0 ? 'directos' : 'indirectos' }}
                </h2>
            </div>

            <span
                class="w-fit rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                {{ $presupuestos->total() }} registros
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
                        <th class="px-4 py-4 text-center">Total</th>
                        <th class="px-4 py-4 text-center">Acción</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                    @forelse ($presupuestos as $presupuesto)
                        <tr class="transition-colors hover:bg-gray-50 dark:hover:bg-gray-800/70">
                            <td class="px-4 py-4 text-center">
                                {{ $presupuesto->n1 }}
                            </td>
                            <td class="px-4 py-4 text-center">
                                {{ $presupuesto->n2 }}
                            </td>
                             <td class="px-4 py-4 text-center">
                                {{ $presupuesto->n1."-".$presupuesto->n2 }}
                            </td>

                            <td class="whitespace-nowrap text-center px-4 py-4 font-medium text-gray-800 dark:text-white">
                                {{ $presupuesto->descripcion }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-center font-medium text-gray-800 dark:text-white">
                                ${{ number_format($presupuesto->total ?? 0, 2, '.', ',') }}
                            </td>
                            <td
                                class="flex justify-center items-center px-4 py-4 font-medium text-gray-800 dark:text-white">
                                <button type="button" onclick="abrirModalMeses(this)"
                                    data-titulo="{{ '(' . $presupuesto->n1 . '-' . $presupuesto->n2 . ') ' . $presupuesto->descripcion ?? 'Detalle mensual' }}"
                                    data-mes1="{{ $presupuesto->mes1 }}" data-mes2="{{ $presupuesto->mes2 }}"
                                    data-mes3="{{ $presupuesto->mes3 }}" data-mes4="{{ $presupuesto->mes4 }}"
                                    data-mes5="{{ $presupuesto->mes5 }}" data-mes6="{{ $presupuesto->mes6 }}"
                                    data-mes7="{{ $presupuesto->mes7 }}" data-mes8="{{ $presupuesto->mes8 }}"
                                    data-mes9="{{ $presupuesto->mes9 }}" data-mes10="{{ $presupuesto->mes10 }}"
                                    data-mes11="{{ $presupuesto->mes11 }}" data-mes12="{{ $presupuesto->mes12 }}"
                                    data-total="{{ $presupuesto->total }}"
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

                <!-- Cuerpo con tabla de 12 columnas -->
                <div class="p-6 overflow-x-auto">

                    <!-- Primera Tabla -->
                    <table class="w-full table-fixed text-sm text-left border border-gray-200 dark:border-gray-700">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-xs">
                            <tr>
                                <th class="w-1/6 px-3 py-2 border-r dark:border-gray-600">Enero</th>
                                <th class="w-1/6 px-3 py-2 border-r dark:border-gray-600">Febrero</th>
                                <th class="w-1/6 px-3 py-2 border-r dark:border-gray-600">Marzo</th>
                                <th class="w-1/6 px-3 py-2 border-r dark:border-gray-600">Abril</th>
                                <th class="w-1/6 px-3 py-2 border-r dark:border-gray-600">Mayo</th>
                                <th class="w-1/6 px-3 py-2">Junio</th>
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
                                <td id="celda-mes5" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes6" class="px-3 py-3 whitespace-nowrap"></td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Segunda Tabla -->
                    <table
                        class="mt-5 w-full table-fixed text-sm text-left border border-gray-200 dark:border-gray-700">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-xs">
                            <tr>
                                <th class="w-1/6 px-3 py-2 border-r dark:border-gray-600">Julio</th>
                                <th class="w-1/6 px-3 py-2 border-r dark:border-gray-600">Agosto</th>
                                <th class="w-1/6 px-3 py-2 border-r dark:border-gray-600">Septiembre</th>
                                <th class="w-1/6 px-3 py-2 border-r dark:border-gray-600">Octubre</th>
                                <th class="w-1/6 px-3 py-2 border-r dark:border-gray-600">Noviembre</th>
                                <th class="w-1/6 px-3 py-2">Diciembre</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-800 dark:text-white">
                            <tr>
                                <td id="celda-mes7" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes8" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes9" class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap">
                                </td>
                                <td id="celda-mes10"
                                    class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap"></td>
                                <td id="celda-mes11"
                                    class="px-3 py-3 border-r dark:border-gray-700 whitespace-nowrap"></td>
                                <td id="celda-mes12" class="px-3 py-3 whitespace-nowrap"></td>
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
                    {{ $presupuestos->firstItem() ?? 0 }} - {{ $presupuestos->lastItem() ?? 0 }}
                </span>
                de
                <span class="font-semibold text-gray-800 dark:text-white">
                    {{ $presupuestos->total() }}
                </span>
                registros
            </p>

            <div class="text-sm">
                {{ $presupuestos->onEachSide(1)->links() }}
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
