<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InvStock;
use App\Models\InvMovimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    // ─── Stock actual de todos los productos ──────────────────────────────────
    public function stock()
    {
        $stock = InvStock::with('producto')
            ->orderByDesc('STK_VALOR_TOTAL')
            ->get()
            ->map(fn($s) => [
                'PRD_ID'          => $s->PRD_ID,
                'producto'        => $s->producto->PRD_DENOMINACION ?? '(desconocido)',
                'cantidad'        => $s->STK_CANTIDAD,
                'precio_promedio' => $s->STK_PRECIO_PROM,
                'valor_total'     => $s->STK_VALOR_TOTAL,
                'ultima_act'      => $s->STK_FECHA_ACT,
            ]);

        return response()->json($stock);
    }

    // ─── Stock de un producto específico ──────────────────────────────────────
    public function stockProducto($prdId)
    {
        $stock = InvStock::with('producto')->where('PRD_ID', $prdId)->first();

        if (!$stock) {
            return response()->json(['PRD_ID' => $prdId, 'cantidad' => 0, 'precio_promedio' => 0, 'valor_total' => 0]);
        }

        return response()->json($stock);
    }

    // ─── Kardex (movimientos) ─────────────────────────────────────────────────
    public function movimientos(Request $request)
    {
        $query = InvMovimiento::with('producto')
            ->when($request->filled('prd_id'), fn($q) => $q->where('PRD_ID', $request->prd_id))
            ->when($request->filled('tipo'),   fn($q) => $q->where('MOV_TIPO', $request->tipo))
            ->when($request->filled('desde'),  fn($q) => $q->whereDate('MOV_FECHA', '>=', $request->desde))
            ->when($request->filled('hasta'),  fn($q) => $q->whereDate('MOV_FECHA', '<=', $request->hasta));

        return response()->json($query->orderByDesc('MOV_ID')->paginate(50));
    }

    // ─── Ajuste manual de inventario ──────────────────────────────────────────
    public function ajuste(Request $request)
    {
        $request->validate([
            'PRD_ID'       => 'required|exists:glb_productos,PRD_ID',
            'MOV_CANTIDAD' => 'required|numeric',
            'MOV_GLOSA'    => 'required|string|max:250',
        ]);

        DB::transaction(function () use ($request) {
            $stock = InvStock::firstOrCreate(
                ['PRD_ID' => $request->PRD_ID],
                ['STK_CANTIDAD' => 0, 'STK_PRECIO_PROM' => 0, 'STK_VALOR_TOTAL' => 0]
            );

            $cantNueva  = $stock->STK_CANTIDAD + $request->MOV_CANTIDAD;
            $valorNuevo = round($cantNueva * $stock->STK_PRECIO_PROM, 2);

            $stock->update([
                'STK_CANTIDAD'    => $cantNueva,
                'STK_VALOR_TOTAL' => $valorNuevo,
            ]);

            InvMovimiento::create([
                'PRD_ID'         => $request->PRD_ID,
                'MOV_TIPO'       => 'A',
                'MOV_ORIGEN'     => 'AJUSTE',
                'MOV_CANTIDAD'   => $request->MOV_CANTIDAD,
                'MOV_PRECIO_UNIT'=> $stock->STK_PRECIO_PROM,
                'MOV_SALDO_CANT' => $cantNueva,
                'MOV_SALDO_VALOR'=> $valorNuevo,
                'MOV_GLOSA'      => $request->MOV_GLOSA,
                'LOG_ID'         => auth()->id() ?? 0,
            ]);
        });

        return response()->json(['message' => 'Ajuste registrado']);
    }
}
