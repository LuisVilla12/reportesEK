<x-app-layout>

    <form action="{{ route('pagos.index') }}" method="GET" class="my-5">

        <div class="flex flex-col gap-3 lg:flex-row">

            <!-- Búsqueda de texto -->
            <div class="relative flex-1">
                <input type="text" name="buscar" value="{{ $buscar }}"
                    placeholder="Buscar dirección, CC, referencia, póliza..."
                    class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-4 pr-4 text-sm text-gray-800 outline-none focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <!-- Búsqueda por fecha -->
            <div class="relative">
                <input type="date" name="fecha" value="{{ $fecha }}"
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <!-- Botón buscar -->
            <button type="submit"
                class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                <i class="bi bi-search mr-1"></i>
                Buscar
            </button>

            <!-- Limpiar -->
            @if ($buscar || $fecha)
                <a href="{{ route('pagos.index') }}"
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
                    Registros de pagos
                </h2>
            </div>

            <span
                class="w-fit rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                {{ $pagos->total() }} registros
            </span>
        </div>
        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
                <thead class="bg-gray-50 text-xs uppercase text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-4 text-center">Area</th>
                        <th class="px-4 py-4 text-center">Area cuenta</th>
                        <th class="px-4 py-4 text-center">CC </th>
                        <th class="px-4 py-4 text-center">Número</th>
                        <th class="px-4 py-4 text-center">Tipo</th>
                        <th class="px-4 py-4 text-center">Fecha</th>
                        <th class="px-4 py-4 text-right">Importe</th>
                        <th class="px-4 py-4 text-center">Referencia</th>
                        <th class="px-4 py-4 text-center">Póliza</th>
                        <th class="px-4 py-4 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                    @forelse ($pagos as $pago)
                        <tr class="transition-colors hover:bg-gray-50 dark:hover:bg-gray-800/70">

                            <td
                                class="text-center whitespace-nowrap px-4 py-4 font-medium text-gray-800 dark:text-white">
                                {{ $pago->area }}
                            </td>
                            <td
                                class="text-center whitespace-nowrap px-4 py-4 font-medium text-gray-800 dark:text-white">
                                {{ $pago->area_cuenta }}
                            </td>

                            <td class="text-center whitespace-nowrap px-4 py-4">
                                <span
                                    class="rounded-md bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                    {{ $pago->cc }}
                                </span>
                            </td>
                            <td
                                class="text-center whitespace-nowrap px-4 py-4 font-medium text-gray-800 dark:text-white">
                                {{ $pago->numero }}
                            </td>
                            <td class="text-center px-4 py-4">{{ $pago->tipo_movimiento }}</td>
                            <td class="whitespace-nowrap px-4 py-4">
                                {{ $pago->fecha }}
                            </td>
                            <td
                                class="whitespace-nowrap px-4 py-4 text-right font-semibold text-gray-800 dark:text-white">
                                ${{ number_format((float) $pago->importe, 2) }}
                            </td>

                            <td class="text-center px-4 py-4">
                                {{ $pago->referencia }}
                            </td>

                            <td class="text-center whitespace-nowrap px-4 py-4">
                                {{ $pago->poliza }}
                            </td>

                            <td class="text-center whitespace-nowrap px-4 py-4">
                                <div class="flex items-center justify-center gap-3">

                                    {{-- Editar --}}
                                    <a href="{{ route('pagos.edit', ['gasto' => $pago]) }}"
                                        class="text-blue-600 hover:text-blue-800" title="Editar">
                                        <x-heroicon-o-pencil-square class="w-5 h-5" />
                                    </a>

                                    {{-- Eliminar --}}
                                    <form action="{{ route('gastos.destroy', ['gasto' => $pago->id]) }}" method="POST"
                                        onsubmit="return confirm('¿Estás seguro de eliminar este gasto?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Eliminar">
                                            <x-heroicon-o-trash class="w-5 h-5" />
                                        </button>
                                    </form>

                                </div>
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

        <!-- Paginación -->
        <div
            class="flex flex-col gap-4 border-t border-gray-200 px-5 py-4 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between">

            <p class="text-sm text-gray-500 dark:text-gray-400">
                Mostrando
                <span class="font-semibold text-gray-800 dark:text-white">
                    {{ $pagos->firstItem() ?? 0 }} - {{ $pagos->lastItem() ?? 0 }}
                </span>
                de
                <span class="font-semibold text-gray-800 dark:text-white">
                    {{ $pagos->total() }}
                </span>
                registros
            </p>

            <div class="text-sm">
                {{ $pagos->onEachSide(1)->links() }}
            </div>

        </div>

    </div>


</x-app-layout>
