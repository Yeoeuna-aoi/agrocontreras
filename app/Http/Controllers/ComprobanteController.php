<?php

namespace App\Http\Controllers;

use App\Models\Comprobante;
use App\Models\ComprobanteDetalle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComprobanteController extends Controller
{
    /* -------------------------------------------------------
     * INDEX – Vista principal Maestro-Detalle
     * ----------------------------------------------------- */
    public function index()
    {
        $clientes         = DB::select('SELECT CLI_ID, CLI_NOMBRES, CLI_APELLIDOS, CLI_DNI FROM clientes WHERE CLI_ESTADO = 1 ORDER BY CLI_NOMBRES');
        $tiposComprobante = DB::select('SELECT TCO_ID, TCO_DESCRIPCION, TCO_ABREV, TCO_SUNAT FROM glb_tipocomprobante WHERE TCO_ESTADO = 1 AND TCO_TIPO = 1 ORDER BY TCO_ID');
        $mediosPago       = DB::select('SELECT MPO_ID, MPO_DESCRIPCION FROM glb_mediopago WHERE MPO_ESTADO = 1 ORDER BY MPO_DESCRIPCION');
        $productos        = DB::select('SELECT PRO_ID, PRO_NOMBRE, PRO_PRECIO FROM productos WHERE PRO_ESTADO = 1 ORDER BY PRO_NOMBRE');

        return view('comprobantes.index', compact(
            'clientes', 'tiposComprobante', 'mediosPago', 'productos'
        ));
    }

    /* -------------------------------------------------------
     * LISTAR – DataTable (AJAX)
     * ----------------------------------------------------- */
    public function listar()
    {
        $data = Comprobante::listar();
        return response()->json(['data' => $data]);
    }

    /* -------------------------------------------------------
     * GUARDAR – Graba cabecera + detalle en transacción
     * ----------------------------------------------------- */
    public function guardar(Request $request)
    {
        $request->validate([
            'CLI_ID'        => 'required|integer',
            'TCO_ID'        => 'required|integer',
            'MPO_ID'        => 'required|string',
            'CPB_SERIE'     => 'required|string|max:4',
            'CPB_FECHA'     => 'required|date',
            'CPB_MONEDA'    => 'required|string|max:3',
            'CPB_FORMAPAGO' => 'required|string',
            'items'         => 'required|array|min:1',
            'items.*.DET_DESCRIPCION'  => 'required|string',
            'items.*.DET_CANTIDAD'     => 'required|numeric|min:0.001',
            'items.*.DET_PRECIOCONIGV' => 'required|numeric|min:0.01',
        ]);

        DB::beginTransaction();
        try {
            $opcion = ($request->CPB_ID && $request->CPB_ID > 0) ? 'U' : 'I';
            $items  = $request->input('items', []);

            // Calcular totales
            $subtotal = 0;
            $totalIgv = 0;
            foreach ($items as $item) {
                $precio = (float)$item['DET_PRECIOCONIGV'];
                $cant   = (float)$item['DET_CANTIDAD'];
                $tot    = round($cant * $precio, 2);
                $sub    = round($tot / 1.18, 2);
                $subtotal += $sub;
                $totalIgv += ($tot - $sub);
            }
            $total = round($subtotal + $totalIgv, 2);

            // Obtener datos del cliente y tipo comprobante para el JSON
            $cliente = DB::selectOne('SELECT * FROM clientes WHERE CLI_ID = ?', [$request->CLI_ID]);
            $tipo    = DB::selectOne('SELECT * FROM glb_tipocomprobante WHERE TCO_ID = ?', [$request->TCO_ID]);

            // Número provisional para inserción
            $serie  = $request->CPB_SERIE;
            $numero = DB::selectOne(
                'SELECT IFNULL(MAX(CPB_NUMERO), 0) + 1 AS siguiente FROM ven_comprobante WHERE CPB_SERIE = ?',
                [$serie]
            );
            $numSig = $opcion === 'I' ? $numero->siguiente : $request->CPB_NUMERO;

            // Armar JSON SUNAT
            $cabeceraJson = array_merge($request->only([
                'CPB_SERIE','CPB_FECHA','CPB_MONEDA','CPB_FORMAPAGO','CPB_OBSERVACION',
            ]), [
                'CPB_NUMERO'     => $numSig,
                'TCO_SUNAT'      => $tipo->TCO_SUNAT    ?? '03',
                'CLI_DNI'        => $cliente->CLI_DNI   ?? '',
                'CLI_NOMBRES'    => $cliente->CLI_NOMBRES  ?? '',
                'CLI_APELLIDOS'  => $cliente->CLI_APELLIDOS ?? '',
                'CLI_DIRECCION'  => $cliente->CLI_DIRECCION ?? '',
                'EMISOR_RUC'     => config('app.emisor_ruc',      '00000000000'),
                'EMISOR_NOMBRE'  => config('app.emisor_nombre',   'AGROCONTRERAS S.A.C.'),
                'EMISOR_UBIGEO'  => config('app.emisor_ubigeo',   '140101'),
                'EMISOR_DIRECCION'=> config('app.emisor_direccion',''),
                'EMISOR_DPTO'    => config('app.emisor_dpto',     ''),
                'EMISOR_PROV'    => config('app.emisor_prov',     ''),
                'EMISOR_DIST'    => config('app.emisor_dist',     ''),
                'EMISOR_TELEFONO'=> config('app.emisor_telefono', ''),
            ]);

            $jsonSunat = Comprobante::generarJsonSunat($cabeceraJson, $items);

            // Guardar cabecera
            $resultado = Comprobante::crud($opcion, [
                'CPB_ID'          => $request->CPB_ID ?? 0,
                'VEN_ID'          => $request->VEN_ID ?? 0,
                'CLI_ID'          => $request->CLI_ID,
                'TCO_ID'          => $request->TCO_ID,
                'MPO_ID'          => $request->MPO_ID,
                'CPB_SERIE'       => $serie,
                'CPB_FECHA'       => $request->CPB_FECHA,
                'CPB_MONEDA'      => $request->CPB_MONEDA,
                'CPB_FORMAPAGO'   => $request->CPB_FORMAPAGO,
                'CPB_SUBTOTAL'    => round($subtotal, 2),
                'CPB_IGV'         => round($totalIgv, 2),
                'CPB_TOTAL'       => $total,
                'CPB_OBSERVACION' => $request->CPB_OBSERVACION ?? '',
                'CPB_JSON'        => json_encode($jsonSunat, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                'CPB_ESTADO'      => 1,
                'LOG_ID'          => auth()->id() ?? 0,
            ]);

            $cpbId = ($opcion === 'I') ? $resultado->nuevo_id : $request->CPB_ID;

            // Si es actualización, eliminar detalles anteriores
            if ($opcion === 'U') {
                DB::delete('DELETE FROM ven_comprobante_det WHERE CPB_ID = ?', [$cpbId]);
            }

            // Insertar detalles
            foreach ($items as $item) {
                ComprobanteDetalle::crud('I', [
                    'CPB_ID'           => $cpbId,
                    'PRO_ID'           => $item['PRO_ID']           ?? 0,
                    'DET_DESCRIPCION'  => $item['DET_DESCRIPCION'],
                    'DET_CANTIDAD'     => $item['DET_CANTIDAD'],
                    'DET_UNIDADMEDIDA' => $item['DET_UNIDADMEDIDA'] ?? 'NIU',
                    'DET_PRECIOCONIGV' => $item['DET_PRECIOCONIGV'],
                    'DET_TIPOIMPUESTO' => $item['DET_TIPOIMPUESTO'] ?? '10',
                ]);
            }

            DB::commit();
            return response()->json([
                'success'      => true,
                'mensaje'      => $resultado->mensaje ?? 'Comprobante guardado',
                'cpb_id'       => $cpbId,
                'serienumero'  => $resultado->serie_numero ?? '',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'mensaje' => $e->getMessage()], 500);
        }
    }

    /* -------------------------------------------------------
     * OBTENER – Carga datos para editar (AJAX)
     * ----------------------------------------------------- */
    public function obtener(int $id)
    {
        $cabecera = DB::select('CALL sp_comprobante_crud(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
            ['S', $id, 0, 0, 0, '001', 'B001', date('Y-m-d'), 'PEN', 'Contado', 0, 0, 0, '', null, 1, 0]);
        $detalles = ComprobanteDetalle::listarPorComprobante($id);
        return response()->json([
            'cabecera' => $cabecera[0] ?? null,
            'detalles' => $detalles,
        ]);
    }

    /* -------------------------------------------------------
     * EMITIR – Cambia estado a Emitido
     * ----------------------------------------------------- */
    public function emitir(int $id)
    {
        try {
            Comprobante::crud('E', ['CPB_ID' => $id]);
            return response()->json(['success' => true, 'mensaje' => 'Comprobante emitido correctamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'mensaje' => $e->getMessage()], 500);
        }
    }

    /* -------------------------------------------------------
     * ANULAR – Baja lógica
     * ----------------------------------------------------- */
    public function anular(int $id)
    {
        try {
            Comprobante::crud('D', ['CPB_ID' => $id]);
            return response()->json(['success' => true, 'mensaje' => 'Comprobante anulado correctamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'mensaje' => $e->getMessage()], 500);
        }
    }

    /* -------------------------------------------------------
     * VER JSON – Devuelve el JSON SUNAT generado
     * ----------------------------------------------------- */
    public function verJson(int $id)
    {
        $row = DB::selectOne('SELECT CPB_JSON, CPB_SERIENUMERO FROM ven_comprobante WHERE CPB_ID = ?', [$id]);
        if (!$row) {
            return response()->json(['success' => false, 'mensaje' => 'No encontrado'], 404);
        }
        return response()->json([
            'success'      => true,
            'serienumero'  => $row->CPB_SERIENUMERO,
            'json'         => json_decode($row->CPB_JSON, true),
        ]);
    }
}
