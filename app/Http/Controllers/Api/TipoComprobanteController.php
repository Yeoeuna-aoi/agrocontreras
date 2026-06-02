<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TipoComprobanteController extends Controller
{
    /**
     * Listar todos los tipos de comprobante
     * GET /api/tipo-comprobante
     */
    public function index()
    {
        try {
            $data = DB::select("CALL sp_tipocomprobante_listar()");
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Buscar por ID — opción 'S'
     * GET /api/tipo-comprobante/{id}
     */
    public function show($id)
    {
        try {
            $data = DB::select(
                "CALL sp_tipocomprobante_crud(?,?,?,?,?,?,?,?,?,?,?)",
                ['S', $id, null, null, null, null, null, null, null, null, null]
            );
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Insertar nuevo registro — opción 'I'
     * POST /api/tipo-comprobante
     */
    public function store(Request $request)
    {
        try {
            // Usar statement para INSERT (evita "Commands out of sync" de PDO)
            DB::statement(
                "CALL sp_tipocomprobante_crud(?,?,?,?,?,?,?,?,?,?,?)",
                [
                    'I',
                    null,
                    $request->TCO_DESCRIPCION,
                    $request->TCO_ABREV,
                    $request->TCO_SUNAT,
                    $request->TCO_IGV,
                    $request->TCO_INICIO,
                    $request->TCO_FINAL,
                    $request->TCO_ESTADO,
                    $request->LOG_ID ?? 1,
                    $request->TCO_TIPO,
                ]
            );
            $nuevoId = DB::select("SELECT LAST_INSERT_ID() as nuevo_id")[0]->nuevo_id;
            return response()->json([
                ['nuevo_id' => $nuevoId, 'mensaje' => 'Registro insertado correctamente']
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Actualizar registro existente — opción 'U'
     * PUT /api/tipo-comprobante/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            DB::statement(
                "CALL sp_tipocomprobante_crud(?,?,?,?,?,?,?,?,?,?,?)",
                [
                    'U',
                    $id,
                    $request->TCO_DESCRIPCION,
                    $request->TCO_ABREV,
                    $request->TCO_SUNAT,
                    $request->TCO_IGV,
                    $request->TCO_INICIO,
                    $request->TCO_FINAL,
                    $request->TCO_ESTADO,
                    $request->LOG_ID ?? 1,
                    $request->TCO_TIPO,
                ]
            );
            return response()->json([
                ['mensaje' => 'Registro actualizado correctamente']
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Eliminación lógica (TCO_ESTADO = 2) — opción 'D'
     * DELETE /api/tipo-comprobante/{id}
     */
    public function destroy($id)
    {
        try {
            DB::statement(
                "CALL sp_tipocomprobante_crud(?,?,?,?,?,?,?,?,?,?,?)",
                ['D', $id, null, null, null, null, null, null, null, null, null]
            );
            return response()->json([
                ['mensaje' => 'Registro eliminado lógicamente']
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
