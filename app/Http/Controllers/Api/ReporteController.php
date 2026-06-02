<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Models\Compra;
use App\Models\InvStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    // ─── Reporte ventas por rango de fechas ───────────────────────────────────
    public function ventas(Request $request)
    {
        $desde = $request->get('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->get('hasta', now()->toDateString());

        $ventas = Venta::with('cliente')
            ->where('VEN_ESTADO', 'C')
            ->whereBetween('VEN_FECHA', [$desde, $hasta])
            ->get();

        return response()->json([
            'desde'    => $desde,
            'hasta'    => $hasta,
            'total'    => $ventas->sum('VEN_TOTAL'),
            'cantidad' => $ventas->count(),
            'items'    => $ventas,
        ]);
    }

    // ─── Ranking de productos más vendidos ────────────────────────────────────
    public function ventasPorProducto(Request $request)
    {
        $desde = $request->get('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->get('hasta', now()->toDateString());

        $resultado = DB::table('ven_ventas_det as d')
            ->join('ven_ventas as v', 'v.VEN_ID', '=', 'd.VEN_ID')
            ->join('glb_productos as p', 'p.PRD_ID', '=', 'd.PRD_ID')
            ->where('v.VEN_ESTADO', 'C')
            ->whereBetween('v.VEN_FECHA', [$desde, $hasta])
            ->select(
                'p.PRD_ID',
                'p.PRD_DENOMINACION as producto',
                DB::raw('SUM(d.DET_CANTIDAD) as cantidad_total'),
                DB::raw('SUM(d.DET_TOTAL) as monto_total')
            )
            ->groupBy('p.PRD_ID', 'p.PRD_DENOMINACION')
            ->orderByDesc('monto_total')
            ->get();

        return response()->json($resultado);
    }

    // ─── Reporte compras por rango de fechas ──────────────────────────────────
    public function compras(Request $request)
    {
        $desde = $request->get('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->get('hasta', now()->toDateString());

        $compras = Compra::with('proveedor')
            ->where('CMP_ESTADO', 'C')
            ->whereBetween('CMP_FECHA', [$desde, $hasta])
            ->get();

        return response()->json([
            'desde'    => $desde,
            'hasta'    => $hasta,
            'total'    => $compras->sum('CMP_TOTAL'),
            'cantidad' => $compras->count(),
            'items'    => $compras,
        ]);
    }

    // ─── Inventario valorizado completo ───────────────────────────────────────
    public function inventario()
    {
        $stock = InvStock::with('producto')
            ->orderByDesc('STK_VALOR_TOTAL')
            ->get()
            ->map(fn($s) => [
                'producto'        => $s->producto->PRD_DENOMINACION ?? '(desconocido)',
                'cantidad'        => $s->STK_CANTIDAD,
                'precio_promedio' => $s->STK_PRECIO_PROM,
                'valor_total'     => $s->STK_VALOR_TOTAL,
            ]);

        return response()->json([
            'valor_inventario' => $stock->sum('valor_total'),
            'total_productos'  => $stock->count(),
            'items'            => $stock,
        ]);
    }

    // ─── Dashboard: resumen ejecutivo del mes actual ──────────────────────────
    public function dashboard()
    {
        $inicio = now()->startOfMonth()->toDateString();
        $hoy    = now()->toDateString();

        $ventasMes  = Venta::where('VEN_ESTADO', 'C')->whereBetween('VEN_FECHA', [$inicio, $hoy])->sum('VEN_TOTAL');
        $comprasMes = Compra::where('CMP_ESTADO', 'C')->whereBetween('CMP_FECHA', [$inicio, $hoy])->sum('CMP_TOTAL');
        $nVentas    = Venta::where('VEN_ESTADO', 'C')->whereBetween('VEN_FECHA', [$inicio, $hoy])->count();
        $nCompras   = Compra::where('CMP_ESTADO', 'C')->whereBetween('CMP_FECHA', [$inicio, $hoy])->count();
        $valorStock = InvStock::sum('STK_VALOR_TOTAL');
        $nProductos = InvStock::where('STK_CANTIDAD', '>', 0)->count();

        return response()->json([
            'mes'               => now()->translatedFormat('F Y'),
            'ventas_mes'        => $ventasMes,
            'compras_mes'       => $comprasMes,
            'num_ventas'        => $nVentas,
            'num_compras'       => $nCompras,
            'valor_inventario'  => $valorStock,
            'productos_con_stock' => $nProductos,
            'margen_bruto'      => $ventasMes - $comprasMes,
        ]);
    }
}
