<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Grupo;
use App\Models\Clase;
use App\Models\Familia;
use App\Models\UnidadMedida;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $productos = Producto::with(['grupo', 'clase', 'familia', 'unidadMedida'])
            ->when($search, function ($q) use ($search) {
                $q->where('PRD_DENOMINACION', 'like', "%{$search}%")
                  ->orWhere('PRD_CODIGO', 'like', "%{$search}%");
            })
            ->orderBy('PRD_ID')
            ->paginate($perPage);

        $grupos   = Grupo::where('GRP_ESTADO', 1)->orderBy('GRP_NOMBRE')->get();
        $unidades = UnidadMedida::where('UMD_ESTADO', 1)->orderBy('UMD_NOMBRE')->get();

        return view('productos.index', compact('productos', 'grupos', 'unidades', 'search', 'perPage'));
    }

    // AJAX: devuelve clases de un grupo (para el select encadenado)
    public function getClases(int $grupoId)
    {
        $clases = Clase::where('GRP_ID', $grupoId)
                       ->where('CLS_ESTADO', 1)
                       ->orderBy('CLS_NOMBRE')
                       ->get(['CLS_ID', 'CLS_NOMBRE']);

        return response()->json($clases);
    }

    // AJAX: devuelve familias de una clase (para el select encadenado)
    public function getFamilias(int $claseId)
    {
        $familias = Familia::where('CLS_ID', $claseId)
                           ->where('FMA_ESTADO', 1)
                           ->orderBy('FMA_NOMBRE')
                           ->get(['FMA_ID', 'FMA_NOMBRE']);

        return response()->json($familias);
    }

    public function store(Request $request)
    {
        // Auto-generar código si no viene del formulario
        if (empty($request->PRD_CODIGO)) {
            $ultimo = DB::table('glb_producto')->max('PRD_CODIGO');
            $nuevo  = $ultimo
                ? str_pad((int)ltrim($ultimo, '0') + 1, 13, '0', STR_PAD_LEFT)
                : '0000000000001';
            $request->merge(['PRD_CODIGO' => $nuevo]);
        }

        $request->validate([
            'GRP_ID'           => 'required|integer',
            'CLS_ID'           => 'required|integer',
            'FMA_ID'           => 'required|integer',
            'UMD_ID'           => 'required|integer',
            'PRD_CODIGO'       => 'required|string|max:40',
            'PRD_DENOMINACION' => 'required|string|max:120',
            'PRD_DESCRIPCION'  => 'nullable|string',
            'PRD_ESTADO'       => 'required|in:1,2',
        ]);

        Producto::create($request->only([
            'GRP_ID', 'CLS_ID', 'FMA_ID', 'UMD_ID',
            'PRD_CODIGO', 'PRD_DENOMINACION', 'PRD_DESCRIPCION', 'PRD_ESTADO',
        ]));

        return redirect()->route('productos.index')
                         ->with('success', 'Producto registrado correctamente.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'GRP_ID'           => 'required|integer',
            'CLS_ID'           => 'required|integer',
            'FMA_ID'           => 'required|integer',
            'UMD_ID'           => 'required|integer',
            'PRD_CODIGO'       => 'required|string|max:40',
            'PRD_DENOMINACION' => 'required|string|max:120',
            'PRD_DESCRIPCION'  => 'nullable|string',
            'PRD_ESTADO'       => 'required|in:1,2',
        ]);

        $producto = Producto::findOrFail($id);
        $producto->update($request->only([
            'GRP_ID', 'CLS_ID', 'FMA_ID', 'UMD_ID',
            'PRD_CODIGO', 'PRD_DENOMINACION', 'PRD_DESCRIPCION', 'PRD_ESTADO',
        ]));

        return redirect()->route('productos.index')
                         ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(int $id)
    {
        Producto::findOrFail($id)->delete();

        return redirect()->route('productos.index')
                         ->with('success', 'Producto eliminado correctamente.');
    }
}
