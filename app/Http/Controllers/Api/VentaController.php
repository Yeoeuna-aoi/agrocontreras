<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\InvStock;
use App\Models\InvMovimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    // ─── Listar ventas ────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Venta::with('cliente')
            ->when($request->filled('estado'), fn($q) => $q->where('VEN_ESTADO', $request->estado))
            ->when($request->filled('desde'),  fn($q) => $q->whereDate('VEN_FECHA', '>=', $request->desde))
            ->when($request->filled('hasta'),  fn($q) => $q->whereDate('VEN_FECHA', '<=', $request->hasta));

        return response()->json($query->orderByDesc('VEN_ID')->paginate(20));
    }

    // ─── Crear venta (borrador) ───────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'VEN_FECHA'    => 'required|date',
            'CLI_ID'       => 'required|exists:glb_clientes,CLI_ID',
            'VEN_TIPODOC'  => 'sometimes|in:01,03',
            'VEN_FORMAPAGO'=> 'sometimes|in:Contado,Credito',
        ]);

        $venta = Venta::create(array_merge($request->all(), ['VEN_ESTADO' => 'B']));

        return response()->json(['message' => 'Venta creada', 'data' => $venta], 201);
    }

    // ─── Ver venta con detalle ────────────────────────────────────────────────
    public function show($id)
    {
        $venta = Venta::with(['cliente', 'detalle.producto'])->findOrFail($id);
        return response()->json($venta);
    }

    // ─── Editar venta (solo borrador) ─────────────────────────────────────────
    public function update(Request $request, $id)
    {
        $venta = Venta::findOrFail($id);

        if ($venta->VEN_ESTADO !== 'B') {
            return response()->json(['message' => 'Solo se puede editar una venta en borrador'], 422);
        }

        $venta->update($request->all());

        return response()->json(['message' => 'Venta actualizada', 'data' => $venta]);
    }

    // ─── Eliminar venta (solo borrador) ───────────────────────────────────────
    public function destroy($id)
    {
        $venta = Venta::findOrFail($id);

        if ($venta->VEN_ESTADO !== 'B') {
            return response()->json(['message' => 'Solo se puede eliminar una venta en borrador'], 422);
        }

        $venta->detalle()->delete();
        $venta->delete();

        return response()->json(['message' => 'Venta eliminada']);
    }

    // ─── Detalle: listar ítems ─────────────────────────────────────────────────
    public function detalle($id)
    {
        $venta = Venta::findOrFail($id);
        return response()->json($venta->detalle()->with('producto')->get());
    }

    // ─── Detalle: agregar ítem ─────────────────────────────────────────────────
    public function agregarDetalle(Request $request, $id)
    {
        $venta = Venta::findOrFail($id);

        if ($venta->VEN_ESTADO !== 'B') {
            return response()->json(['message' => 'No se puede editar una venta confirmada o anulada'], 422);
        }

        $request->validate([
            'PRD_ID'          => 'required|exists:glb_productos,PRD_ID',
            'DET_CANTIDAD'    => 'required|numeric|min:0.0001',
            'DET_PRECIO_UNIT' => 'required|numeric|min:0',
        ]);

        $igvRate  = 0.18;
        $subtotal = round($request->DET_CANTIDAD * $request->DET_PRECIO_UNIT, 2);
        $igv      = round($subtotal * $igvRate, 2);
        $total    = $subtotal + $igv;

        $item = VentaDetalle::create([
            'VEN_ID'          => $id,
            'PRD_ID'          => $request->PRD_ID,
            'DET_CANTIDAD'    => $request->DET_CANTIDAD,
            'DET_PRECIO_UNIT' => $request->DET_PRECIO_UNIT,
            'DET_IGV'         => $igv,
            'DET_SUBTOTAL'    => $subtotal,
            'DET_TOTAL'       => $total,
        ]);

        $this->recalcularTotales($venta);

        return response()->json(['message' => 'Ítem agregado', 'data' => $item], 201);
    }

    // ─── Detalle: eliminar ítem ────────────────────────────────────────────────
    public function eliminarDetalle($id, $detId)
    {
        $venta = Venta::findOrFail($id);

        if ($venta->VEN_ESTADO !== 'B') {
            return response()->json(['message' => 'No se puede editar una venta confirmada o anulada'], 422);
        }

        VentaDetalle::where('VEN_ID', $id)->where('DET_ID', $detId)->delete();
        $this->recalcularTotales($venta);

        return response()->json(['message' => 'Ítem eliminado']);
    }

    // ─── Confirmar venta → valida stock y descuenta ────────────────────────────
    public function confirmar($id)
    {
        $venta = Venta::with('detalle')->findOrFail($id);

        if ($venta->VEN_ESTADO !== 'B') {
            return response()->json(['message' => 'La venta ya está confirmada o anulada'], 422);
        }

        if ($venta->detalle->isEmpty()) {
            return response()->json(['message' => 'La venta no tiene ítems'], 422);
        }

        // Validar stock antes de cualquier cambio
        $errores = [];
        foreach ($venta->detalle as $item) {
            $stock = InvStock::where('PRD_ID', $item->PRD_ID)->first();
            $disponible = $stock ? $stock->STK_CANTIDAD : 0;

            if ($disponible < $item->DET_CANTIDAD) {
                $errores[] = [
                    'PRD_ID'      => $item->PRD_ID,
                    'requerido'   => $item->DET_CANTIDAD,
                    'disponible'  => $disponible,
                ];
            }
        }

        if (!empty($errores)) {
            return response()->json([
                'message' => 'Stock insuficiente para uno o más productos',
                'errores' => $errores,
            ], 422);
        }

        DB::transaction(function () use ($venta) {
            foreach ($venta->detalle as $item) {
                $stock = InvStock::where('PRD_ID', $item->PRD_ID)->first();

                $cantNueva   = $stock->STK_CANTIDAD - $item->DET_CANTIDAD;
                $valorNuevo  = round($cantNueva * $stock->STK_PRECIO_PROM, 2);

                $stock->update([
                    'STK_CANTIDAD'    => $cantNueva,
                    'STK_VALOR_TOTAL' => $valorNuevo,
                ]);

                // Kardex
                InvMovimiento::create([
                    'PRD_ID'         => $item->PRD_ID,
                    'MOV_TIPO'       => 'S',
                    'MOV_ORIGEN'     => 'VENTA',
                    'MOV_REF_ID'     => $venta->VEN_ID,
                    'MOV_CANTIDAD'   => $item->DET_CANTIDAD,
                    'MOV_PRECIO_UNIT'=> $stock->STK_PRECIO_PROM,
                    'MOV_SALDO_CANT' => $cantNueva,
                    'MOV_SALDO_VALOR'=> $valorNuevo,
                    'MOV_GLOSA'      => "Venta #{$venta->VEN_ID}",
                ]);
            }

            $venta->update(['VEN_ESTADO' => 'C']);
        });

        return response()->json(['message' => 'Venta confirmada y stock descontado']);
    }

    // ─── Anular venta → repone inventario ─────────────────────────────────────
    public function anular($id)
    {
        $venta = Venta::with('detalle')->findOrFail($id);

        if ($venta->VEN_ESTADO === 'A') {
            return response()->json(['message' => 'La venta ya está anulada'], 422);
        }

        DB::transaction(function () use ($venta) {
            if ($venta->VEN_ESTADO === 'C') {
                foreach ($venta->detalle as $item) {
                    $stock = InvStock::firstOrCreate(
                        ['PRD_ID' => $item->PRD_ID],
                        ['STK_CANTIDAD' => 0, 'STK_PRECIO_PROM' => 0, 'STK_VALOR_TOTAL' => 0]
                    );

                    $cantNueva  = $stock->STK_CANTIDAD + $item->DET_CANTIDAD;
                    $valorNuevo = round($cantNueva * $stock->STK_PRECIO_PROM, 2);

                    $stock->update([
                        'STK_CANTIDAD'    => $cantNueva,
                        'STK_VALOR_TOTAL' => $valorNuevo,
                    ]);

                    InvMovimiento::create([
                        'PRD_ID'         => $item->PRD_ID,
                        'MOV_TIPO'       => 'E',
                        'MOV_ORIGEN'     => 'ANULA_VENTA',
                        'MOV_REF_ID'     => $venta->VEN_ID,
                        'MOV_CANTIDAD'   => $item->DET_CANTIDAD,
                        'MOV_PRECIO_UNIT'=> $stock->STK_PRECIO_PROM,
                        'MOV_SALDO_CANT' => $cantNueva,
                        'MOV_SALDO_VALOR'=> $valorNuevo,
                        'MOV_GLOSA'      => "Anulación Venta #{$venta->VEN_ID}",
                    ]);
                }
            }

            $venta->update(['VEN_ESTADO' => 'A']);
        });

        return response()->json(['message' => 'Venta anulada y stock repuesto']);
    }

    private function recalcularTotales(Venta $venta): void
    {
        $venta->refresh();
        $subtotal = $venta->detalle()->sum('DET_SUBTOTAL');
        $igv      = $venta->detalle()->sum('DET_IGV');
        $venta->update([
            'VEN_SUBTOTAL' => $subtotal,
            'VEN_IGV'      => $igv,
            'VEN_TOTAL'    => $subtotal + $igv,
        ]);
    }
}
