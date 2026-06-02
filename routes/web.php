<?php

use App\Http\Controllers\MedioPagoController;
use App\Http\Controllers\EstadoCivilController;
use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\TipoComprobanteWebController;
use App\Http\Controllers\Web\ProductoController;
use App\Http\Controllers\Web\ProveedorController;
use App\Http\Controllers\Web\Parametros\GrupoController;
use App\Http\Controllers\Web\Parametros\ClaseController;
use App\Http\Controllers\Web\Parametros\FamiliaController;
use App\Http\Controllers\Web\Parametros\UnidadMedidaController;
use App\Http\Controllers\Web\Parametros\IngredienteController;
use Illuminate\Support\Facades\Route;

// Raíz: si hay sesión va al dashboard, si no va al login
Route::get('/', function () {
    return session('token')
        ? redirect()->route('dashboard')
        : redirect()->route('login.form');
});

// Login / Logout / Registro (rutas públicas)
Route::get ('/login',    [AuthWebController::class, 'loginForm'])->name('login.form');
Route::post('/login',    [AuthWebController::class, 'login'])->name('login.web');
Route::post('/logout',   [AuthWebController::class, 'logout'])->name('logout.web');
Route::get ('/register', [AuthWebController::class, 'registerForm'])->name('register.form');
Route::post('/register', [AuthWebController::class, 'register'])->name('register.web');

// ═══════════════════════════════════════════════════════════════════
// Rutas protegidas — solo con sesión activa
// ═══════════════════════════════════════════════════════════════════
Route::middleware('check.session')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ── CONFIGURACIÓN GENERAL ────────────────────────────────────
    Route::resource('medio_pago',   MedioPagoController::class);
    Route::resource('estado_civil', EstadoCivilController::class);

    Route::get('/tipo-comprobante',         [TipoComprobanteWebController::class, 'index'])->name('tipo-comprobante.index');
    Route::post('/tipo-comprobante',        [TipoComprobanteWebController::class, 'store'])->name('tipo-comprobante.store');
    Route::put('/tipo-comprobante/{id}',    [TipoComprobanteWebController::class, 'update'])->name('tipo-comprobante.update');
    Route::delete('/tipo-comprobante/{id}', [TipoComprobanteWebController::class, 'destroy'])->name('tipo-comprobante.destroy');

    // ── PARÁMETROS ───────────────────────────────────────────────
    Route::prefix('parametros')->name('parametros.')->group(function () {

        // Grupos
        Route::get('/grupos',              [GrupoController::class, 'index'])->name('grupos.index');
        Route::post('/grupos',             [GrupoController::class, 'store'])->name('grupos.store');
        Route::put('/grupos/{id}',         [GrupoController::class, 'update'])->name('grupos.update');
        Route::delete('/grupos/{id}',      [GrupoController::class, 'destroy'])->name('grupos.destroy');

        // Clases
        Route::get('/clases',              [ClaseController::class, 'index'])->name('clases.index');
        Route::post('/clases',             [ClaseController::class, 'store'])->name('clases.store');
        Route::put('/clases/{id}',         [ClaseController::class, 'update'])->name('clases.update');
        Route::delete('/clases/{id}',      [ClaseController::class, 'destroy'])->name('clases.destroy');

        // Familias
        Route::get('/familias',            [FamiliaController::class, 'index'])->name('familias.index');
        Route::post('/familias',           [FamiliaController::class, 'store'])->name('familias.store');
        Route::put('/familias/{id}',       [FamiliaController::class, 'update'])->name('familias.update');
        Route::delete('/familias/{id}',    [FamiliaController::class, 'destroy'])->name('familias.destroy');

        // Unidades de Medida
        Route::get('/unidades',            [UnidadMedidaController::class, 'index'])->name('unidades.index');
        Route::post('/unidades',           [UnidadMedidaController::class, 'store'])->name('unidades.store');
        Route::put('/unidades/{id}',       [UnidadMedidaController::class, 'update'])->name('unidades.update');
        Route::delete('/unidades/{id}',    [UnidadMedidaController::class, 'destroy'])->name('unidades.destroy');

        // Ingredientes
        Route::get('/ingredientes',        [IngredienteController::class, 'index'])->name('ingredientes.index');
        Route::post('/ingredientes',       [IngredienteController::class, 'store'])->name('ingredientes.store');
        Route::put('/ingredientes/{id}',   [IngredienteController::class, 'update'])->name('ingredientes.update');
        Route::delete('/ingredientes/{id}',[IngredienteController::class, 'destroy'])->name('ingredientes.destroy');
    });

    // ── CATÁLOGO — PROVEEDORES ───────────────────────────────────
    Route::prefix('proveedores')->name('proveedores.')->group(function () {
        Route::get('/',        [ProveedorController::class, 'index'])->name('index');
        Route::post('/',       [ProveedorController::class, 'store'])->name('store');
        Route::put('/{id}',    [ProveedorController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProveedorController::class, 'destroy'])->name('destroy');
    });

    // ── CATÁLOGO — PRODUCTOS ─────────────────────────────────────
    // AJAX selects encadenados y toggle (deben ir ANTES del resource)
    Route::get('/productos/clases/{grupoId}',   [ProductoController::class, 'getClases'])
         ->name('productos.clases');
    Route::get('/productos/familias/{claseId}', [ProductoController::class, 'getFamilias'])
         ->name('productos.familias');
    Route::patch('/productos/{id}/toggle',      [ProductoController::class, 'toggleEstado'])
         ->name('productos.toggle');

    Route::resource('productos', ProductoController::class)
         ->except(['create', 'edit', 'show']);
});
