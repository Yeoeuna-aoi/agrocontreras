<?php
namespace App\Http\Controllers\Web\Parametros;

use App\Http\Controllers\Controller;
use App\Models\Clase;
use App\Models\Grupo;
use Illuminate\Http\Request;

class ClaseController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $perPage = (int) $request->input('per_page', 10);

        $registros = Clase::with('grupo')
            ->when($search, fn($q) => $q->where('CLS_NOMBRE', 'like', "%{$search}%"))
            ->orderBy('CLS_NOMBRE')
            ->paginate($perPage);

        $grupos = Grupo::where('GRP_ESTADO', 1)->orderBy('GRP_NOMBRE')->get();

        return view('parametros.clases.index', compact('registros', 'search', 'perPage', 'grupos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'GRP_ID'     => 'required|integer',
            'CLS_NOMBRE' => 'required|string|max:200',
        ]);

        $usuario = auth()->user()->name ?? 'SISTEMA';

        Clase::create([
            'GRP_ID'     => $request->GRP_ID,
            'CLS_NOMBRE' => strtoupper($request->CLS_NOMBRE),
            'CLS_ESTADO' => 1,
            'USR_CREA'   => $usuario,
            'FEC_CREA'   => now(),
        ]);

        return redirect()->route('parametros.clases.index')
            ->with('success', 'CLASE REGISTRADA CORRECTAMENTE.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'GRP_ID'     => 'required|integer',
            'CLS_NOMBRE' => 'required|string|max:200',
        ]);

        $clase   = Clase::findOrFail($id);
        $usuario = auth()->user()->name ?? 'SISTEMA';

        $data = [
            'GRP_ID'     => $request->GRP_ID,
            'CLS_NOMBRE' => strtoupper($request->CLS_NOMBRE),
            'USR_MODI'   => $usuario,
            'FEC_MODI'   => now(),
        ];

        if ($clase->CLS_ESTADO == 1 && $request->CLS_ESTADO == 2) {
            $data['USR_BAJA'] = $usuario;
            $data['FEC_BAJA'] = now();
        }
        $data['CLS_ESTADO'] = $request->CLS_ESTADO ?? $clase->CLS_ESTADO;

        $clase->update($data);

        return redirect()->route('parametros.clases.index')
            ->with('success', 'CLASE ACTUALIZADA CORRECTAMENTE.');
    }

    public function destroy(int $id)
    {
        try {
            Clase::findOrFail($id)->delete();
            return redirect()->route('parametros.clases.index')
                ->with('success', 'CLASE ELIMINADA CORRECTAMENTE.');
        } catch (\Exception $e) {
            return redirect()->route('parametros.clases.index')
                ->with('error', 'No se puede eliminar la clase porque tiene registros asociados.');
        }
    }
}
