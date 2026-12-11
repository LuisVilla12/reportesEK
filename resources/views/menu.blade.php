<x-app-layout>
    <h2 class="dark:text-white mt-4">Presupuesto</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-5">
    <!-- Catálogo Directos -->
    <a href="{{ route('directo.index') }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-blue-500 dark:hover:border-blue-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-book-open class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-blue-600 dark:group-hover:text-blue-400 text-center">
            Catálogo Directos
        </span>
    </a>
        <!-- Catálogo de Pagos -->
    <a href="{{ route('movimientos.index',['tipo'=>0]) }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-amber-500 dark:hover:border-amber-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-banknotes class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-amber-600 dark:group-hover:text-amber-400 text-center">
            Movimientos Directos
        </span>
    </a>


    {{-- MOVIMIENTOS --}}
    <a href="{{ route('movimientos.create',['tipo'=>0]) }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-emerald-500 dark:hover:border-emerald-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-plus-circle class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 text-center">
            Registro de movimiento Directo
        </span>
    </a>
    <a></a>

    <a href="{{ route('indirecto.index') }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-indigo-500 dark:hover:border-indigo-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-book-open class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 text-center">
            Catálogo Indirectos
        </span>
    </a>
    <!-- Catálogo de Pagos -->
    <a href="{{ route('movimientos.index',['tipo'=>1]) }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-amber-500 dark:hover:border-amber-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-banknotes class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-amber-600 dark:group-hover:text-amber-400 text-center">
            Movimientos Indirectos
        </span>
    </a>
    <a href="{{ route('movimientos.create',['tipo'=>1]) }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-emerald-500 dark:hover:border-emerald-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-plus-circle class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 text-center">
            Registro de movimiento Indirecto
        </span>
    </a>

</div>

    <h2 class="dark:text-white mt-4">Financiero</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-5">
        <!-- Registro de Pago -->
    <a href="{{ route('pagos.create') }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-emerald-500 dark:hover:border-emerald-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-plus-circle class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 text-center">
            Registro de Pago
        </span>
    </a>

    <!-- Catálogo de Pagos -->
    <a href="{{ route('pagos.index') }}"
       class="group flex flex-col items-center justify-center p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm hover:shadow-md hover:border-amber-500 dark:hover:border-amber-400 hover:-translate-y-1 transition-all duration-200">
        <div class="p-3 mb-3 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-200">
            <x-heroicon-o-banknotes class="w-7 h-7" />
        </div>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 group-hover:text-amber-600 dark:group-hover:text-amber-400 text-center">
            Pagos
        </span>
    </a>
</div>

</x-app-layout>
