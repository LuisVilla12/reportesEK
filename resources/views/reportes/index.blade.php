<x-app-layout>
    <div
        class="overflow-hidden mt-4 rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">

        <div
            class="flex flex-col gap-2 border-b border-gray-200 px-5 py-4 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">
                    Reportes generados
                </h2>
            </div>
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
                <thead class="bg-gray-50 text-xs uppercase text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-4 text-center">Numero</th>
                        <th class="px-4 py-4 text-center">Nombre</th>
                        <th class="px-4 py-4 text-center">Estado</th>
                        <th class="px-4 py-4 text-center">Archivo</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                    @forelse ($reportes as $reporte)
                        <tr class="transition-colors hover:bg-gray-50 dark:hover:bg-gray-800/70">
                            <td class="px-4 py-4 text-center">
                                {{ $reporte->id }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 font-medium text-gray-800 dark:text-white">
                                {{ $reporte->nombre }}
                            </td>
                            <td class="px-4 py-4 text-center">
                                @php
                                    $color = match ($reporte->estado) {
                                        'pendiente' => 'bg-yellow-100 text-yellow-800',
                                        'procesando' => 'bg-blue-100 text-blue-800',
                                        'completado' => 'bg-green-100 text-green-800',
                                        'error' => 'bg-red-100 text-red-800',
                                        default => 'bg-gray-100 text-gray-800',
                                    };
                                @endphp

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $color }}">
                                    {{ ucfirst($reporte->estado) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                @if($reporte->estado=='completado')
                                    <a href="{{ route('reportes.descargar', $reporte->id) }}"
                                    class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-download"></i> Descargar
                                    </a>
                                @else
                                    Pendiente
                                @endif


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
                    {{ $reportes->firstItem() ?? 0 }} - {{ $reportes->lastItem() ?? 0 }}
                </span>
                de
                <span class="font-semibold text-gray-800 dark:text-white">
                    {{ $reportes->total() }}
                </span>
                registros
            </p>

            <div class="text-sm">
                {{ $reportes->onEachSide(1)->links() }}
            </div>

        </div>

    </div>


</x-app-layout>
