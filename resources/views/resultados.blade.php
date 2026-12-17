<x-app-layout>
<h2 class="mt-4 pb-2 text-xl font-semibold text-gray-800 border-b border-gray-200 dark:text-white dark:border-gray-700">
  Reportes
</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-5">
    <a href="{{route('impresion.catalogo',['tipo'=>$tipo])}}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-blue-500 dark:hover:border-blue-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-folder-open class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-blue-600 dark:group-hover:text-blue-400 text-center">
            Catalogo
        </span>
    </a>
    <a href="{{route('impresion.presupuesto',['tipo'=>$tipo])}}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-blue-500 dark:hover:border-blue-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-calculator class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-blue-600 dark:group-hover:text-blue-400 text-center">
            Presupuesto
        </span>
    </a>
    <a href="{{route('impresion.movimientos',['tipo'=>$tipo])}}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-blue-500 dark:hover:border-blue-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-clipboard-document-check class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-blue-600 dark:group-hover:text-blue-400 text-center">
            Validación de movimientos
        </span>
    </a>

    <a href=""
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-blue-500 dark:hover:border-blue-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-table-cells class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-blue-600 dark:group-hover:text-blue-400 text-center">
            Concentrado de movimientos
        </span>
    </a>
    <a href="" class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-amber-500 dark:hover:border-amber-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-200">
        <x-heroicon-o-arrows-right-left class="w-7 h-7" />        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-amber-600 dark:group-hover:text-amber-400 text-center">
            Comparativo
        </span>
    </a>

    <a href=""
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-amber-500 dark:hover:border-amber-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-presentation-chart-bar class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-amber-600 dark:group-hover:text-amber-400 text-center">
            Resumen del comparativo
        </span>
    </a>


    <a href=""
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-emerald-500 dark:hover:border-emerald-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-tag class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 text-center">
            Resumen por concepto
        </span>
    </a>
    <a href=""
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-red-500 dark:hover:border-red-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-receipt-percent  class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-red-600 dark:group-hover:text-red-400 text-center">
            Resumen por gasto
        </span>
    </a>

     <a href=""
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-purple-500 dark:hover:border-purple-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-banknotes  class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-purple-600 dark:group-hover:text-purple-400 text-center">
            Reporte de efectivo
        </span>
    </a>
</div>
</x-app-layout>
