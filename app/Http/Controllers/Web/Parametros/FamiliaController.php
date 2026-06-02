<?php
namespace App\Http\Controllers\Web\Parametros;

use App\Http\Controllers\Controller;
use App\Models\Familia;
use App\Models\Clase;
use Illuminate\Http\Request;

class FamiliaController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $perPage = (int) $request->input('per_page', 10);

        $registros = Familia::with('clase')
            ->when($search, fn($q) => $q->where('FMA_NOMBRE', 'like', "%{$search}%"))
            ->orderBy('FMA_NOMBRE')
            ->paginate($perPage);

        $clases = Clase::where('CLS_ESTADO', 1)->orderBy('CLS_NOMBRE')->get();

        return view('parametros.familias.index', compact('registros', 'search', 'perPage', 'clases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'CLS_ID'     => 'required|integer',
            'FMA_NOMBRE' => 'required|string|max:200',
        ]);

        $usuario = auth()->user()->name ?? 'SISTEMA';

        Familia::create([
            'CLS_ID'     => $request->CLS_ID,
            'FMA_NOMBRE' => strtoupper($request->FMA_NOMBRE),
            'FMA_ESTADO' => 1,
            'USR_CREA'   => $usuario,
            'FEC_CREA'   => now(),
        ]);

        return redirect()->route('parametros.familias.index')
            ->with('success', 'FAMILIA REGISTRADA CORRECTAMENTE.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'CLS_ID'     => 'required|integer',
            'FMA_NOMBRE' => 'required|string|max:200',
        ]);

        $familia = Familia::findOrFail($id);
        $usuario = auth()->user()->name ?? 'SISTEMA';

        $data = [
            'CLS_ID'     => $request->CLS_ID,
            'FMA_NOMBRE' => strtoupper($request->FMA_NOMBRE),
            'USR_MODI'   => $usuario,
            'FEC_MODI'   => now(),
        ];

        if ($familia->FMA_ESTADO == 1 && $request->FMA_ESTADO == 2) {
            $data['USR_BAJA'] = $usuario;
            $data['FEC_BAJA'] = now();
        }
        $data['FMA_ESTADO'] = $request->FMA_ESTADO ?? $familia->FMA_ESTADO;

        $familia->update($data);

        return redirect()->route('parametros.familias.index')
            ->with('success', 'FAMILIA ACTUALIZADA CORRECTAMENTE.');
    }

    public function destroy(int $id)
    {
        try {
            Familia::findOrFail($id)->delete();
            return redirect()->route('parametros.familias.index')
                ->with('success', 'FAMILIA ELIMINADA CORRECTAMENTE.');
        } catch (\Exception $e) {
            return redirect()->route('parametros.familias.index')
                ->with('error', 'No se puede eliminar la familia porque tiene registros asociados.');
        }
    }
}
