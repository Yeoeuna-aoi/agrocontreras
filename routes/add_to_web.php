<?php
// ============================================================
// AGREGAR ESTAS RUTAS A: routes/web.php
// (dentro del grupo que ya tengas con auth middleware)
// ============================================================

use App\Http\Controllers\ComprobanteController;

Route::middleware(['auth'])->group(function () {
    Route::prefix('comprobantes')->name('comprobantes.')->group(function () {
        Route::get('/',             [ComprobanteController::class, 'index'])   ->name('index');
        Route::get('/listar',       [ComprobanteController::class, 'listar'])  ->name('listar');
        Route::post('/guardar',     [ComprobanteController::class, 'guardar']) ->name('guardar');
        Route::get('/obtener/{id}', [ComprobanteController::class, 'obtener']) ->name('obtener');
        Route::post('/emitir/{id}', [ComprobanteController::class, 'emitir'])  ->name('emitir');
        Route::post('/anular/{id}', [ComprobanteController::class, 'anular'])  ->name('anular');
        Route::get('/json/{id}',    [ComprobanteController::class, 'verJson']) ->name('json');
    });
});
