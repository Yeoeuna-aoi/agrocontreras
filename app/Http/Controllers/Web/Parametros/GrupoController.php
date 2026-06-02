<?php
namespace App\Http\Controllers\Web\Parametros;

use App\Http\Controllers\Controller;
use App\Models\Grupo;
use Illuminate\Http\Request;

class GrupoController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $perPage = (int) $request->input('per_page', 10);

        $registros = Grupo::when($search, fn($q) => $q->where('GRP_NOMBRE', 'like', "%{$search}%")
                                                        ->orWhere('GRP_TIPO', 'like', "%{$search}%"))
            ->orderBy('GRP_CODIGO')
            ->paginate($perPage);

        return view('parametros.grupos.index', compact('registros', 'search', 'perPage'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'GRP_NOMBRE'      => 'required|string|max:200',
            'GRP_TIPO'        => 'nullable|string|max:50',
            'GRP_CONTINUIDAD' => 'nullable|string|max:2',
            'GRP_VIGENCIA'    => 'nullable|string|max:2',
        ]);

        $usuario      = auth()->user()->name ?? 'SISTEMA';
        $ultimoCodigo = Grupo::max('GRP_CODIGO') ?? 0;

        Grupo::create([
            'GRP_CODIGO'      => $ultimoCodigo + 1,
            'GRP_NOMBRE'      => strtoupper($request->GRP_NOMBRE),
            'GRP_TIPO'        => strtoupper($request->GRP_TIPO ?? ''),
            'GRP_CONTINUIDAD' => $request->GRP_CONTINUIDAD ?? 'SI',
            'GRP_VIGENCIA'    => $request->GRP_VIGENCIA    ?? 'SI',
            'GRP_ESTADO'      => 1,
            'USR_CREA'        => $usuario,
            'FEC_CREA'        => now(),
        ]);

        return redirect()->route('parametros.grupos.index')
            ->with('success', 'GRUPO REGISTRADO CORRECTAMENTE.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'GRP_NOMBRE'      => 'required|string|max:200',
            'GRP_TIPO'        => 'nullable|string|max:50',
            'GRP_CONTINUIDAD' => 'nullable|string|max:2',
            'GRP_VIGENCIA'    => 'nullable|string|max:2',
        ]);

        $grupo   = Grupo::findOrFail($id);
        $usuario = auth()->user()->name ?? 'SISTEMA';

        $grupo->update([
            'GRP_NOMBRE'      => strtoupper($request->GRP_NOMBRE),
            'GRP_TIPO'        => strtoupper($request->GRP_TIPO ?? ''),
            'GRP_CONTINUIDAD' => $request->GRP_CONTINUIDAD ?? 'SI',
            'GRP_VIGENCIA'    => $request->GRP_VIGENCIA    ?? 'SI',
            'GRP_ESTADO'      => $request->GRP_ESTADO ?? $grupo->GRP_ESTADO,
            'USR_MODI'        => $usuario,
            'FEC_MODI'        => now(),
        ]);

        return redirect()->route('parametros.grupos.index')
            ->with('success', 'GRUPO ACTUALIZADO CORRECTAMENTE.');
    }

    public function destroy(int $id)
    {
        try {
            Grupo::findOrFail($id)->delete();
            return redirect()->route('parametros.grupos.index')
                ->with('success', 'GRUPO ELIMINADO CORRECTAMENTE.');
        } catch (\Exception $e) {
            return redirect()->route('parametros.grupos.index')
                ->with('error', 'No se puede eliminar el grupo porque tiene registros asociados.');
        }
    }
}
