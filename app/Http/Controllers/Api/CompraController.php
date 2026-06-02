<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\InvStock;
use App\Models\InvMovimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    // ─── Listar compras ───────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Compra::with('proveedor')
            ->when($request->filled('estado'), fn($q) => $q->where('CMP_ESTADO', $request->estado))
            ->when($request->filled('desde'),  fn($q) => $q->whereDate('CMP_FECHA', '>=', $request->desde))
            ->when($request->filled('hasta'),  fn($q) => $q->whereDate('CMP_FECHA', '<=', $request->hasta));

        return response()->json($query->orderByDesc('CMP_ID')->paginate(20));
    }

    // ─── Crear compra (borrador) ───────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'CMP_FECHA' => 'required|date',
            'PRV_ID'    => 'required|exists:glb_proveedores,PRV_ID',
        ]);

        $compra = Compra::create(array_merge($request->all(), ['CMP_ESTADO' => 'B']));

        return response()->json(['message' => 'Compra creada', 'data' => $compra], 201);
    }

    // ─── Ver compra con detalle ────────────────────────────────────────────────
    public function show($id)
    {
        $compra = Compra::with(['proveedor', 'detalle.producto'])->findOrFail($id);
        return response()->json($compra);
    }

    // ─── Editar compra (solo borrador) ────────────────────────────────────────
    public function update(Request $request, $id)
    {
        $compra = Compra::findOrFail($id);

        if ($compra->CMP_ESTADO !== 'B') {
            return response()->json(['message' => 'Solo se puede editar una compra en borrador'], 422);
        }

        $compra->update($request->all());

        return response()->json(['message' => 'Compra actualizada', 'data' => $compra]);
    }

    // ─── Eliminar compra (solo borrador) ──────────────────────────────────────
    public function destroy($id)
    {
        $compra = Compra::findOrFail($id);

        if ($compra->CMP_ESTADO !== 'B') {
            return response()->json(['message' => 'Solo se puede eliminar una compra en borrador'], 422);
        }

        $compra->detalle()->delete();
        $compra->delete();

        return response()->json(['message' => 'Compra eliminada']);
    }

    // ─── Detalle: listar ítems ─────────────────────────────────────────────────
    public function detalle($id)
    {
        $compra = Compra::findOrFail($id);
        return response()->json($compra->detalle()->with('producto')->get());
    }

    // ─── Detalle: agregar ítem ─────────────────────────────────────────────────
    public function agregarDetalle(Request $request, $id)
    {
        $compra = Compra::findOrFail($id);

        if ($compra->CMP_ESTADO !== 'B') {
            return response()->json(['message' => 'No se puede editar una compra confirmada o anulada'], 422);
        }

        $request->validate([
            'PRD_ID'         => 'required|exists:glb_productos,PRD_ID',
            'DET_CANTIDAD'   => 'required|numeric|min:0.0001',
            'DET_PRECIO_UNIT'=> 'required|numeric|min:0',
        ]);

        $igvRate  = 0.18;
        $subtotal = round($request->DET_CANTIDAD * $request->DET_PRECIO_UNIT, 2);
        $igv      = round($subtotal * $igvRate, 2);
        $total    = $subtotal + $igv;

        $item = CompraDetalle::create([
            'CMP_ID'          => $id,
            'PRD_ID'          => $request->PRD_ID,
            'DET_CANTIDAD'    => $request->DET_CANTIDAD,
            'DET_PRECIO_UNIT' => $request->DET_PRECIO_UNIT,
            'DET_IGV'         => $igv,
            'DET_SUBTOTAL'    => $subtotal,
            'DET_TOTAL'       => $total,
        ]);

        $this->recalcularTotales($compra);

        return response()->json(['message' => 'Ítem agregado', 'data' => $item], 201);
    }

    // ─── Detalle: eliminar ítem ────────────────────────────────────────────────
    public function eliminarDetalle($id, $detId)
    {
        $compra = Compra::findOrFail($id);

        if ($compra->CMP_ESTADO !== 'B') {
            return response()->json(['message' => 'No se puede editar una compra confirmada o anulada'], 422);
        }

        CompraDetalle::where('CMP_ID', $id)->where('DET_ID', $detId)->delete();
        $this->recalcularTotales($compra);

        return response()->json(['message' => 'Ítem eliminado']);
    }

    // ─── Confirmar compra → actualiza inventario ───────────────────────────────
    public function confirmar($id)
    {
        $compra = Compra::with('detalle')->findOrFail($id);

        if ($compra->CMP_ESTADO !== 'B') {
            return response()->json(['message' => 'La compra ya está confirmada o anulada'], 422);
        }

        if ($compra->detalle->isEmpty()) {
            return response()->json(['message' => 'La compra no tiene ítems'], 422);
        }

        DB::transaction(function () use ($compra) {
            foreach ($compra->detalle as $item) {
                $stock = InvStock::firstOrCreate(
                    ['PRD_ID' => $item->PRD_ID],
                    ['STK_CANTIDAD' => 0, 'STK_PRECIO_PROM' => 0, 'STK_VALOR_TOTAL' => 0]
                );

                // Precio promedio ponderado
                $cantAnterior  = $stock->STK_CANTIDAD;
                $precioAnterior= $stock->STK_PRECIO_PROM;
                $cantNueva     = $item->DET_CANTIDAD;
                $precioNuevo   = $item->DET_PRECIO_UNIT;
                $cantTotal     = $cantAnterior + $cantNueva;

                $precioProm = $cantTotal > 0
                    ? (($cantAnterior * $precioAnterior) + ($cantNueva * $precioNuevo)) / $cantTotal
                    : $precioNuevo;

                $stock->update([
                    'STK_CANTIDAD'    => $cantTotal,
                    'STK_PRECIO_PROM' => round($precioProm, 4),
                    'STK_VALOR_TOTAL' => round($cantTotal * $precioProm, 2),
                ]);

                // Kardex
                InvMovimiento::create([
                    'PRD_ID'         => $item->PRD_ID,
                    'MOV_TIPO'       => 'E',
                    'MOV_ORIGEN'     => 'COMPRA',
                    'MOV_REF_ID'     => $compra->CMP_ID,
                    'MOV_CANTIDAD'   => $item->DET_CANTIDAD,
                    'MOV_PRECIO_UNIT'=> $item->DET_PRECIO_UNIT,
                    'MOV_SALDO_CANT' => $cantTotal,
                    'MOV_SALDO_VALOR'=> round($cantTotal * $precioProm, 2),
                    'MOV_GLOSA'      => "Compra #{$compra->CMP_ID}",
                ]);
            }

            $compra->update(['CMP_ESTADO' => 'C']);
        });

        return response()->json(['message' => 'Compra confirmada y stock actualizado']);
    }

    // ─── Anular compra → revierte inventario ──────────────────────────────────
    public function anular($id)
    {
        $compra = Compra::with('detalle')->findOrFail($id);

        if ($compra->CMP_ESTADO === 'A') {
            return response()->json(['message' => 'La compra ya está anulada'], 422);
        }

        DB::transaction(function () use ($compra) {
            if ($compra->CMP_ESTADO === 'C') {
                foreach ($compra->detalle as $item) {
                    $stock = InvStock::where('PRD_ID', $item->PRD_ID)->first();
                    if ($stock) {
                        $cantNueva   = max(0, $stock->STK_CANTIDAD - $item->DET_CANTIDAD);
                        $valorNuevo  = round($cantNueva * $stock->STK_PRECIO_PROM, 2);
                        $stock->update([
                            'STK_CANTIDAD'    => $cantNueva,
                            'STK_VALOR_TOTAL' => $valorNuevo,
                        ]);

                        // Kardex reversa
                        InvMovimiento::create([
                            'PRD_ID'         => $item->PRD_ID,
                            'MOV_TIPO'       => 'S',
                            'MOV_ORIGEN'     => 'ANULA_COMPRA',
                            'MOV_REF_ID'     => $compra->CMP_ID,
                            'MOV_CANTIDAD'   => $item->DET_CANTIDAD,
                            'MOV_PRECIO_UNIT'=> $item->DET_PRECIO_UNIT,
                            'MOV_SALDO_CANT' => $cantNueva,
                            'MOV_SALDO_VALOR'=> $valorNuevo,
                            'MOV_GLOSA'      => "Anulación Compra #{$compra->CMP_ID}",
                        ]);
                    }
                }
            }

            $compra->update(['CMP_ESTADO' => 'A']);
        });

        return response()->json(['message' => 'Compra anulada']);
    }

    // ─── Helper: recalcular totales de cabecera ────────────────────────────────
    private function recalcularTotales(Compra $compra): void
    {
        $compra->refresh();
        $subtotal = $compra->detalle()->sum('DET_SUBTOTAL');
        $igv      = $compra->detalle()->sum('DET_IGV');
        $compra->update([
            'CMP_SUBTOTAL' => $subtotal,
            'CMP_IGV'      => $igv,
            'CMP_TOTAL'    => $subtotal + $igv,
        ]);
    }
}
