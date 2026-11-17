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

Route::get('/reportes/diferencia-saldos-clientes', [AppController::class, 'diferenciaSaldosClientes'])->name('reportes.diferencia-saldos-clientes');

Route::get('/reportes/anticipo-proveedores', [AppController::class, 'anticipoProveedores'])->name('reportes.anticipo-proveedores');

require __DIR__.'/auth.php';
