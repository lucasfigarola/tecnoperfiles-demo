<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ObraController;
use App\Http\Controllers\PisoController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\EstadisticasPisoController;
use App\Http\Controllers\TipologiaController;
use App\Http\Controllers\ProveedorController;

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

// Panel de administración (solo para admin)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        // Obras
        Route::get('/obras', [ObraController::class, 'index'])->name('obras.index');
        Route::get('/obras/create', [ObraController::class, 'create'])->name('obras.create');
        Route::post('/obras', [ObraController::class, 'store'])->name('obras.store');
        Route::get('/obras/{obra}', [ObraController::class, 'show'])->name('obras.show');
        Route::get('/obras/{obra}/pisos', [ObraController::class, 'verPisos'])->name('obras.pisos');

        // Pisos
        Route::get('/pisos', [PisoController::class, 'index'])->name('pisos.index');
        Route::get('/obras/{obra}/pisos/create', [PisoController::class, 'create'])->name('pisos.create');
        Route::post('/obras/{obra}/pisos', [PisoController::class, 'store'])->name('pisos.store');
        Route::get('/obras/{obra}/pisos/{piso}', [PisoController::class, 'show'])->name('pisos.show');
        Route::post('/pisos/{piso}/adjudicar', [CompraController::class, 'store'])->name('compras.store');
        Route::get('/pisos/{piso}/edit', [PisoController::class, 'edit'])->name('pisos.edit');
        Route::put('/pisos/{piso}', [PisoController::class, 'update'])->name('pisos.update');

        // Tipologias
        Route::get('/tipologias', [TipologiaController::class, 'index'])->name('tipologias.index');
        Route::get('/tipologias/create', [TipologiaController::class, 'create'])->name('tipologias.create');
        Route::post('/tipologias', [TipologiaController::class, 'store'])->name('tipologias.store');
        Route::get('/tipologias/{tipologia}/edit', [TipologiaController::class, 'edit'])->name('tipologias.edit');
        Route::put('/tipologias/{tipologia}', [TipologiaController::class, 'update'])->name('tipologias.update');

        // Proveedores
        Route::get('/proveedores', [ProveedorController::class, 'index'])->name('proveedores.index');
        Route::get('/proveedores/create', [ProveedorController::class, 'create'])->name('proveedores.create');
        Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');
        Route::get('/proveedores/{proveedor}/edit', [ProveedorController::class, 'edit'])->name('proveedores.edit');
        Route::put('/proveedores/{proveedor}', [ProveedorController::class, 'update'])->name('proveedores.update');

        // Ítems
        Route::get('/pisos/{piso}/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/pisos/{piso}/items', [ItemController::class, 'store'])->name('items.store');

        // Estadísticas del piso
        Route::get('/pisos/{piso}/estadisticas', [EstadisticasPisoController::class, 'show'])->name('pisos.estadisticas');

        // Compras
        Route::post('/pisos/{piso}/compras', [CompraController::class, 'store'])->name('compras.store');
        Route::get('/pisos/{piso}/compras', [CompraController::class, 'show'])->name('compras.show');
        Route::get('/compras/historial', [CompraController::class, 'historial'])->name('compras.historial');
    });

require __DIR__.'/auth.php';
