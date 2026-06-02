<?php
namespace App\Http\Controllers\Web\Parametros;

use App\Http\Controllers\Controller;
use App\Models\UnidadMedida;
use Illuminate\Http\Request;

class UnidadMedidaController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $perPage = (int) $request->input('per_page', 10);

        $registros = UnidadMedida::when($search, fn($q) => $q->where('UMD_NOMBRE', 'like', "%{$search}%"))
            ->orderBy('UMD_NOMBRE')
            ->paginate($perPage);

        return view('parametros.unidades.index', compact('registros', 'search', 'perPage'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'UMD_NOMBRE' => 'required|string|max:200',
        ]);

        $usuario = auth()->user()->name ?? 'SISTEMA';

        UnidadMedida::create([
            'UMD_NOMBRE' => strtoupper($request->UMD_NOMBRE),
            'UMD_ESTADO' => 1,
            'USR_CREA'   => $usuario,
            'FEC_CREA'   => now(),
        ]);

        return redirect()->route('parametros.unidades.index')
            ->with('success', 'UNIDAD DE MEDIDA REGISTRADA CORRECTAMENTE.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'UMD_NOMBRE' => 'required|string|max:200',
        ]);

        $unidad  = UnidadMedida::findOrFail($id);
        $usuario = auth()->user()->name ?? 'SISTEMA';

        $data = [
            'UMD_NOMBRE' => strtoupper($request->UMD_NOMBRE),
            'USR_MODI'   => $usuario,
            'FEC_MODI'   => now(),
        ];

        if ($unidad->UMD_ESTADO == 1 && $request->UMD_ESTADO == 2) {
            $data['USR_BAJA'] = $usuario;
            $data['FEC_BAJA'] = now();
        }
        $data['UMD_ESTADO'] = $request->UMD_ESTADO ?? $unidad->UMD_ESTADO;

        $unidad->update($data);

        return redirect()->route('parametros.unidades.index')
            ->with('success', 'UNIDAD DE MEDIDA ACTUALIZADA CORRECTAMENTE.');
    }

    public function destroy(int $id)
    {
        try {
            UnidadMedida::findOrFail($id)->delete();
            return redirect()->route('parametros.unidades.index')
                ->with('success', 'UNIDAD DE MEDIDA ELIMINADA CORRECTAMENTE.');
        } catch (\Exception $e) {
            return redirect()->route('parametros.unidades.index')
                ->with('error', 'No se puede eliminar la unidad porque tiene registros asociados.');
        }
    }
}
