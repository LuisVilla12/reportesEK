<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/reportes', [AppController::class, 'index'])->name('reportes');

// Reportes Mago
Route::get('/reportes/diferencia-saldos-clientes', [AppController::class, 'diferenciaSaldosClientes'])->name('reportes.diferencia-saldos-clientes');
// Reportes Nancy
Route::get('/reportes/anticipo-proveedores', [AppController::class, 'anticipoProveedores'])->name('reportes.anticipo-proveedores');
Route::get('/reportes/otros-cargos', [AppController::class, 'otrosCargos'])->name('reportes.otros-cargos');
Route::get('/reportes/programacion-pagos-contables', [AppController::class, 'programacionPagosContables'])->name('reportes.programacion-pagos');

//Reporte Postventa
Route::get('/reportes/reporte-postventa', [AppController::class, 'reportePostventa'])->name('reportes.reporte-postventa');

//Valor Proyecto
Route::get('/reportes/valor-proyecto', [AppController::class, 'valorProyecto'])->name('reportes.valor-proyecto');

//Fondo de garantia
Route::get('/reportes/fondo-garantia-contratista', [AppController::class, 'fondoGarantiaConstratista'])->name('reportes.fondo-garantia-contratista');


require __DIR__.'/auth.php';
