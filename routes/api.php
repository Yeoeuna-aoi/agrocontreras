<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TipoComprobanteController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\CompraController;
use App\Http\Controllers\Api\VentaController;
use App\Http\Controllers\Api\InventarioController;
use App\Http\Controllers\Api\ReporteController;

/*
|--------------------------------------------------------------------------
| API Routes — AgroContreras
|--------------------------------------------------------------------------
|
| Ruta pública : POST /api/login
| Rutas protegidas: todas las demás requieren Bearer Token (Sanctum)
|
*/

// -----------------------------------------------------------------------
// RUTAS PÚBLICAS — sin autenticación
// -----------------------------------------------------------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// -----------------------------------------------------------------------
// RUTAS PROTEGIDAS — requieren Bearer Token en header Authorization
// -----------------------------------------------------------------------
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);

    // GLB_TIPOCOMPROBANTE — CRUD via Stored Procedures
    Route::get   ('/tipo-comprobante',         [TipoComprobanteController::class, 'index']);
    Route::get   ('/tipo-comprobante/{id}',    [TipoComprobanteController::class, 'show']);
    Route::post  ('/tipo-comprobante',         [TipoComprobanteController::class, 'store']);
    Route::put   ('/tipo-comprobante/{id}',    [TipoComprobanteController::class, 'update']);
    Route::delete('/tipo-comprobante/{id}',    [TipoComprobanteController::class, 'destroy']);

    // ─── Clientes ────────────────────────────────────────────────────────────
    Route::get   ('/clientes',        [ClienteController::class, 'index']);
    Route::post  ('/clientes',        [ClienteController::class, 'store']);
    Route::get   ('/clientes/{id}',   [ClienteController::class, 'show']);
    Route::put   ('/clientes/{id}',   [ClienteController::class, 'update']);
    Route::delete('/clientes/{id}',   [ClienteController::class, 'destroy']);

    // ─── Compras ─────────────────────────────────────────────────────────────
    Route::get   ('/compras',                          [CompraController::class, 'index']);
    Route::post  ('/compras',                          [CompraController::class, 'store']);
    Route::get   ('/compras/{id}',                     [CompraController::class, 'show']);
    Route::put   ('/compras/{id}',                     [CompraController::class, 'update']);
    Route::delete('/compras/{id}',                     [CompraController::class, 'destroy']);
    Route::get   ('/compras/{id}/detalle',             [CompraController::class, 'detalle']);
    Route::post  ('/compras/{id}/detalle',             [CompraController::class, 'agregarDetalle']);
    Route::delete('/compras/{id}/detalle/{detId}',     [CompraController::class, 'eliminarDetalle']);
    Route::post  ('/compras/{id}/confirmar',           [CompraController::class, 'confirmar']);
    Route::post  ('/compras/{id}/anular',              [CompraController::class, 'anular']);

    // ─── Ventas ──────────────────────────────────────────────────────────────
    Route::get   ('/ventas',                           [VentaController::class, 'index']);
    Route::post  ('/ventas',                           [VentaController::class, 'store']);
    Route::get   ('/ventas/{id}',                      [VentaController::class, 'show']);
    Route::put   ('/ventas/{id}',                      [VentaController::class, 'update']);
    Route::delete('/ventas/{id}',                      [VentaController::class, 'destroy']);
    Route::get   ('/ventas/{id}/detalle',              [VentaController::class, 'detalle']);
    Route::post  ('/ventas/{id}/detalle',              [VentaController::class, 'agregarDetalle']);
    Route::delete('/ventas/{id}/detalle/{detId}',      [VentaController::class, 'eliminarDetalle']);
    Route::post  ('/ventas/{id}/confirmar',            [VentaController::class, 'confirmar']);
    Route::post  ('/ventas/{id}/anular',               [VentaController::class, 'anular']);

    // ─── Inventario ──────────────────────────────────────────────────────────
    Route::get ('/inventario/stock',                   [InventarioController::class, 'stock']);
    Route::get ('/inventario/stock/{prdId}',           [InventarioController::class, 'stockProducto']);
    Route::get ('/inventario/movimientos',             [InventarioController::class, 'movimientos']);
    Route::post('/inventario/ajuste',                  [InventarioController::class, 'ajuste']);

    // ─── Reportes ────────────────────────────────────────────────────────────
    Route::get('/reportes/ventas',                     [ReporteController::class, 'ventas']);
    Route::get('/reportes/ventas/productos',           [ReporteController::class, 'ventasPorProducto']);
    Route::get('/reportes/compras',                    [ReporteController::class, 'compras']);
    Route::get('/reportes/inventario',                 [ReporteController::class, 'inventario']);
    Route::get('/reportes/dashboard',                  [ReporteController::class, 'dashboard']);
});
