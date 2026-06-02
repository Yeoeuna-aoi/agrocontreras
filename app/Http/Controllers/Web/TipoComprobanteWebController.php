<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;

class TipoComprobanteWebController extends Controller
{
    /**
     * Verifica que el token de sesión sea válido en Sanctum
     */
    private function verificarToken(): void
    {
        $token = session('token');

        if (!$token || !PersonalAccessToken::findToken($token)) {
            abort(redirect()->route('login.form')
                ->with('error', 'Sesión expirada. Inicia sesión nuevamente.'));
        }
    }

    /**
     * Listar todos los tipos de comprobante
     */
    public function index()
    {
        $this->verificarToken();

        $rows = DB::select("CALL sp_tipocomprobante_listar()");
        $comprobantes = array_map(fn($row) => (array) $row, $rows);

        return view('tipo_comprobante.index', compact('comprobantes'));
    }

    /**
     * Insertar nuevo tipo de comprobante
     */
    public function store(Request $request)
    {
        $this->verificarToken();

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

        return redirect()->route('tipo-comprobante.index')
            ->with('success', 'Tipo de comprobante registrado correctamente.');
    }

    /**
     * Actualizar tipo de comprobante existente
     */
    public function update(Request $request, $id)
    {
        $this->verificarToken();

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

        return redirect()->route('tipo-comprobante.index')
            ->with('success', 'Tipo de comprobante actualizado correctamente.');
    }

    /**
     * Eliminación lógica (TCO_ESTADO = 2)
     */
    public function destroy($id)
    {
        $this->verificarToken();

        DB::statement(
            "CALL sp_tipocomprobante_crud(?,?,?,?,?,?,?,?,?,?,?)",
            ['D', $id, null, null, null, null, null, null, null, null, null]
        );

        return redirect()->route('tipo-comprobante.index')
            ->with('success', 'Tipo de comprobante eliminado correctamente.');
    }
}
