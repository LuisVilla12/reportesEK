<x-app-layout>
<h2 class="mt-4 pb-2 text-xl font-semibold text-gray-800 border-b border-gray-200 dark:text-white dark:border-gray-700">
  Presupuesto directo
</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-5">
    <!-- Catálogo Directos -->
    <a href="{{ route('presupuesto.index',['tipo'=>0]) }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-blue-500 dark:hover:border-blue-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-chart-pie class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-blue-600 dark:group-hover:text-blue-400 text-center">
            Presupuesto
        </span>
    </a>
    <!-- Catálogo Directos -->
    <a href="{{ route('directo.index') }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-blue-500 dark:hover:border-blue-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-book-open class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-blue-600 dark:group-hover:text-blue-400 text-center">
            Catálogo
        </span>
    </a>
    <a href="{{route('comparativo.index',0)}}" class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-amber-500 dark:hover:border-amber-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-200">
        <x-heroicon-o-scale class="w-7 h-7" />        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-amber-600 dark:group-hover:text-amber-400 text-center">
            Comparativos
        </span>
    </a>
    <!-- Catálogo de Pagos -->
    <a href="{{ route('movimientos.index',['tipo'=>0]) }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-amber-500 dark:hover:border-amber-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-banknotes class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-amber-600 dark:group-hover:text-amber-400 text-center">
            Movimientos
        </span>
    </a>


    {{-- MOVIMIENTOS --}}
    <a href="{{ route('movimientos.create',['tipo'=>0]) }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-emerald-500 dark:hover:border-emerald-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-plus-circle class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 text-center">
            Registro de movimiento
        </span>
    </a>
    {{-- CALCULAR ACOMULADOS --}}
    <a href="{{ route('calcular.acomulados',['tipo'=>0]) }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-red-500 dark:hover:border-red-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-calculator  class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-red-600 dark:group-hover:text-red-400 text-center">
            Calcular acomulados
        </span>
    </a>

     <a href="{{route('resultados.index',['tipo'=>0])}}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-purple-500 dark:hover:border-purple-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform duration-200">
        <x-heroicon-o-document-chart-bar class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-purple-600 dark:group-hover:text-purple-400 text-center">
            Imprimir
        </span>
    </a>


</div>

<h2 class="mt-4 pb-2 text-xl font-semibold text-gray-800 border-b border-gray-200 dark:text-white dark:border-gray-700">
  Presupuesto indirecto
</h2>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-5">
    <a href="{{ route('presupuesto.index',['tipo'=>1]) }}"
        class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-blue-500 dark:hover:border-blue-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-chart-pie class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-blue-600 dark:group-hover:text-blue-400 text-center">
            Presupuesto
        </span>
    </a>
    <a href="{{ route('indirecto.index') }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-indigo-500 dark:hover:border-indigo-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-book-open class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 text-center">
            Catálogo
        </span>
    </a>
    <a href="{{route('comparativo.index',1)}}" class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-amber-500 dark:hover:border-amber-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-200">
        <x-heroicon-o-scale class="w-7 h-7" />        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-amber-600 dark:group-hover:text-amber-400 text-center">
            Comparativos
        </span>
    </a>
    <!-- Catálogo de Pagos -->
    <a href="{{ route('movimientos.index',['tipo'=>1]) }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-amber-500 dark:hover:border-amber-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-banknotes class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-amber-600 dark:group-hover:text-amber-400 text-center">
            Movimientos
        </span>
    </a>
    <a href="{{ route('movimientos.create',['tipo'=>1]) }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-emerald-500 dark:hover:border-emerald-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-plus-circle class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 text-center">
            Registro de movimiento
        </span>
    </a>
    {{-- CALCULAR ACOMULADOS --}}
    <a href="{{ route('calcular.acomulados',['tipo'=>1]) }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-red-500 dark:hover:border-red-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-calculator  class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-red-600 dark:group-hover:text-red-400 text-center">
            Calcular acomulados
        </span>
    </a>
    {{-- Reportes --}}
    <a href="{{route('resultados.index',['tipo'=>1])}}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-purple-500 dark:hover:border-purple-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform duration-200">
        <x-heroicon-o-document-chart-bar class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-purple-600 dark:group-hover:text-purple-400 text-center">
            Imprimir
        </span>
    </a>
</div>



</div>

</x-app-layout>
