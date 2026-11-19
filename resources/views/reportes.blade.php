<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Listado de reportes') }}
        </h2>
    </x-slot>


@php
    $reportes = [
        ['nombre' => 'Requisición de pagos', 'icono' => 'calendar-days', 'url' => '/reportes/requisicion-pagos', 'estado' => 'disabled'],
        ['nombre' => 'Costo directo', 'icono' => 'document-text', 'url' => '/reportes/costo-directo', 'estado' => 'disabled'],
        ['nombre' => 'Componente inflacionario', 'icono' => 'chart-bar', 'url' => '/reportes/componente-inflacionario', 'estado' => 'disabled'],
        ['nombre' => 'Presupuesto', 'icono' => 'user-group', 'url' => '/reportes/presupuesto', 'estado' => 'disabled'],
        ['nombre' => 'Valor proyecto', 'icono' => 'trophy', 'url' => '/reportes/valor-proyecto', 'estado' => 'disabled'],
        ['nombre' => 'Fondo de garantia contratista', 'icono' => 'archive-box', 'url' => '/reportes/fondo-garantia-contratista', 'estado' => 'disabled'],
        ['nombre' => 'Programación de pagos contables', 'icono' => 'arrows-right-left', 'url' => '/reportes/programacion-pagos-contables', 'estado' => 'abled'],
        ['nombre' => 'Anticipo a proveedores', 'icono' => 'shopping-cart', 'url' => '/reportes/anticipo-proveedores', 'estado' => 'abled'],
        ['nombre' => 'Diferencia de saldos clientes', 'icono' => 'users', 'url' => '/reportes/diferencia-saldos-clientes', 'estado' => 'abled'],
        ['nombre' => 'Reporte de postventa', 'icono' => 'banknotes', 'url' => '/reportes/reporte-postventa', 'estado' => 'abled'],
        ['nombre'=>'Vales de salida por almacenes', 'icono'=>'banknotes', 'url'=>'/reportes/vales-salida-almacenes', 'estado' => 'disabled'],
        ['nombre'=>'Otros cargos', 'icono'=>'banknotes', 'url'=>'/reportes/otros-cargos', 'estado' => 'abled'],
        ];
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

@push('scripts')
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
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

    @foreach($reportes as $index => $reporte)
        <a href="{{ $reporte['url'] ?? '#' }}"
           class="mt-5 group flex flex-col items-center justify-center min-h-[160px] p-6
           bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700
           rounded-xl shadow-sm transition-all duration-200
           hover:border-blue-400 hover:shadow-md hover:-translate-y-1"
           disabled="{{ $reporte['estado'] === 'disabled' ? 'true' : 'false' }}"
           >

            <div class="mt-5 flex items-center justify-center w-14 h-14 mb-4
                        rounded-xl bg-blue-50 dark:bg-blue-900/30
                        text-blue-600 dark:text-blue-400
                        group-hover:bg-blue-100">

                <x-dynamic-component
                    :component="'heroicon-o-' . $reporte['icono']"
                    class="w-7 h-7"
                />

            </div>

            <span class="text-sm font-semibold text-center
                         text-gray-700 dark:text-gray-200
                         group-hover:text-blue-600">
                {{ $reporte['nombre'] }}
            </span>

        </a>
    @endforeach

</div>

</x-app-layout>





