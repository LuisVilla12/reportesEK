<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DirectoController;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\IndirectoController;
use App\Http\Controllers\CentroController;
use App\Http\Controllers\ComparativoController;
use App\Http\Controllers\MovimientosController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\PresupuestoController;
use App\Services\ComparativoService;


Route::get('/', function () {
    return view('auth.login');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/mis-reportes', [AppController::class, 'reportes'])->name('reporte.index');
    Route::get('/reportes/{reporte}/descargar', [AppController::class, 'descargar'])->name('reportes.descargar');
    Route::get('/catalogos', [AppController::class, 'catalogos'])->name('app.catalogos');
    Route::get('/catalogo/centros', [CentroController::class, 'index'])->name('centros.index');
});



Route::middleware(['auth', 'tipo:9'])->group(function () {
    Route::get('/usuarios', [RegisteredUserController::class, 'index'])->name('users.index');
});

Route::middleware(['auth', 'tipo:0,1'])->group(function () {
    Route::get('/dashboard', function () {return view('dashboard');})->middleware(['auth', 'verified'])->name('dashboard');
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
    //Presupuestos
    Route::get('/reportes/presupuestos', [AppController::class, 'presupuesto'])->name('reportes.presupuestos');
    //Costos directos
    Route::get('/reportes/costos-directos', [AppController::class, 'costoDirecto'])->name('reportes.costos-directos');
    //Requisición de pagos
    Route::get('/reportes/requisicion-pagos', [AppController::class, 'requisicionPagos'])->name('reportes.requisicion-pagos');
    //Componente inflacionario
    Route::get('/reportes/componente-inflacionario', [AppController::class, 'componenteInflacionario'])->name('reportes.componente-finlacionario');
    //Vale de salida
    Route::get('/reportes/vale-salida', [AppController::class, 'valeSalida'])->name('reportes.vale-salida');
});

Route::middleware(['auth', 'tipo:1,2'])->group(function () {
    Route::get('/presupuestos', [AppController::class, 'presupuestos'])->name('presupuestos');
    Route::get('/financiero', [AppController::class, 'financiero'])->name('financiero');
    Route::get('/catalogo/directo', [DirectoController::class, 'index'])->name('directo.index');
    Route::get('/catalogo/indirecto', [IndirectoController::class, 'index'])->name('indirecto.index');
    Route::get('/gastos', [GastoController::class, 'index'])->name('pagos.index');

    // Movimientos
    Route::get('/movimientos/{tipo}', [MovimientosController::class, 'index'])->whereIn('tipo', ['0', '1'])->name('movimientos.index');
    Route::get('/registrar-movimiento/{tipo}', [MovimientosController::class, 'create'])->whereIn('tipo', ['0', '1'])->name('movimientos.create');
    Route::post('/registrar-movimiento/{tipo}', [MovimientosController::class, 'store'])->whereIn('tipo', ['0', '1'])->name('movimientos.store');
    Route::get('/movimiento/{movimiento}/editar', [MovimientosController::class, 'edit'])->name('movimientos.edit');
    Route::put('/movimiento/{movimientos}', [MovimientosController::class, 'update'])->name('movimientos.update');

    // Actualizar pagos y tb movimientos
    Route::get('/pago/{gasto}/editar', [GastoController::class, 'edit'])->name('pagos.edit');
    Route::put('/pago/{gasto}', [GastoController::class, 'update'])->name('pagos.update');
    Route::delete('/gastos/{gasto}', [GastoController::class, 'destroy'])->name('gastos.destroy');

    //Comparativo
    Route::get('/comparativo/{tipo}', [ComparativoController::class, 'index'])->name('comparativo.index');

    //Carga de presupuesto
    Route::get('/presupuesto/{tipo}', [PresupuestoController::class, 'index'])->whereIn('tipo', ['0', '1'])->name('presupuesto.index');

    Route::get('/calcular-acomulados/{tipo}', [ComparativoController::class, 'create'])->whereIn('tipo', ['0', '1'])->name('calcular.acomulados');

    Route::post('/calcular-acomulados/{tipo}',[ComparativoController::class, 'store'])->whereIn('tipo', ['0', '1'])->name('actualizar.acomulados');

    });

    // CONSULTAS CATALOGOS
    Route::get('/pagos/consultar-catalogo', [GastoController::class, 'consultarCatalogo'])->name('pagos.consultar-catalogo');
    Route::get('/movimientos/validar-catalogo/{tipo}',[MovimientosController::class, 'validarCatalogo'])->name('movimientos.validarCatalogo');
    Route::get('/resultados/{tipo}',[ReporteController::class, 'index'])->name('resultados.index');

    //IMPRESIONES
    Route::get('/impresion/catalogo/{tipo}', [ReporteController::class,'catalogo'])->name('impresion.catalogo');
    Route::get('/impresion/presupuesto/{tipo}', [ReporteController::class,'presupuesto'])->name('impresion.presupuesto');
    Route::get('/impresion/movimientos/{tipo}', [ReporteController::class,'validacionMovimiento'])->name('impresion.movimientos');
    Route::get('/impresion/resumen/{tipo}', [ReporteController::class,'resumen'])->name('impresion.resumen');


    Route::middleware(['auth', 'tipo:2'])->group(function () {
        Route::get('/registro-pago', [GastoController::class, 'create'])->name('pagos.create');
        Route::post('/registro-pago', [GastoController::class, 'store'])->name('pagos.store');
    });




// TESTEO
Route::get('/probar-comparativo/{mes}', function (
    $mes,
    ComparativoService $service
) {
    $service->generarDirectos((int) $mes);

    return response()->json([
        'success' => true,
        'message' => 'Comparativo de Directos generado correctamente.',
        'mes' => $mes,
    ]);
});

require __DIR__ . '/auth.php';
