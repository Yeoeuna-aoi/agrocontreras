<?php
namespace App\Http\Controllers\Web\Parametros;

use App\Http\Controllers\Controller;
use App\Models\Ingrediente;
use Illuminate\Http\Request;

class IngredienteController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $perPage = (int) $request->input('per_page', 10);

        $registros = Ingrediente::when($search, fn($q) => $q->where('ING_NOMBRE', 'like', "%{$search}%"))
            ->orderBy('ING_NOMBRE')
            ->paginate($perPage);

        return view('parametros.ingredientes.index', compact('registros', 'search', 'perPage'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ING_NOMBRE' => 'required|string|max:200',
        ]);

        $usuario = auth()->user()->name ?? 'SISTEMA';

        Ingrediente::create([
            'ING_NOMBRE'      => strtoupper($request->ING_NOMBRE),
            'ING_DESCRIPCION' => $request->ING_DESCRIPCION ? strtoupper($request->ING_DESCRIPCION) : null,
            'ING_ESTADO'      => 1,
            'USR_CREA'        => $usuario,
            'FEC_CREA'        => now(),
        ]);

        return redirect()->route('parametros.ingredientes.index')
            ->with('success', 'INGREDIENTE REGISTRADO CORRECTAMENTE.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'ING_NOMBRE' => 'required|string|max:200',
        ]);

        $ingrediente = Ingrediente::findOrFail($id);
        $usuario     = auth()->user()->name ?? 'SISTEMA';

        $data = [
            'ING_NOMBRE'      => strtoupper($request->ING_NOMBRE),
            'ING_DESCRIPCION' => $request->ING_DESCRIPCION ? strtoupper($request->ING_DESCRIPCION) : null,
            'USR_MODI'        => $usuario,
            'FEC_MODI'        => now(),
        ];

        if ($ingrediente->ING_ESTADO == 1 && $request->ING_ESTADO == 2) {
            $data['USR_BAJA'] = $usuario;
            $data['FEC_BAJA'] = now();
        }
        $data['ING_ESTADO'] = $request->ING_ESTADO ?? $ingrediente->ING_ESTADO;

        $ingrediente->update($data);

        return redirect()->route('parametros.ingredientes.index')
            ->with('success', 'INGREDIENTE ACTUALIZADO CORRECTAMENTE.');
    }

    public function destroy(int $id)
    {
        try {
            Ingrediente::findOrFail($id)->delete();
            return redirect()->route('parametros.ingredientes.index')
                ->with('success', 'INGREDIENTE ELIMINADO CORRECTAMENTE.');
        } catch (\Exception $e) {
            return redirect()->route('parametros.ingredientes.index')
                ->with('error', 'No se puede eliminar el ingrediente porque tiene registros asociados.');
        }
    }
}
