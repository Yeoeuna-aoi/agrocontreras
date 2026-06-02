<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $perPage = (int) $request->input('per_page', 10);

        $registros = Proveedor::when($search, fn($q) =>
            $q->where('PRV_RAZON_SOCIAL', 'like', "%{$search}%")
              ->orWhere('PRV_RUC', 'like', "%{$search}%")
        )->orderBy('PRV_RAZON_SOCIAL')->paginate($perPage);

        return view('proveedores.index', compact('registros', 'search', 'perPage'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'PRV_RAZON_SOCIAL' => 'required|string|max:200',
            'PRV_RUC'          => 'nullable|string|max:20',
        ]);

        $usuario = auth()->user()->name ?? 'SISTEMA';

        Proveedor::create([
            'PRV_RUC'             => $request->PRV_RUC ? strtoupper($request->PRV_RUC) : null,
            'PRV_RAZON_SOCIAL'    => strtoupper($request->PRV_RAZON_SOCIAL),
            'PRV_NOMBRE_COMERCIAL'=> $request->PRV_NOMBRE_COMERCIAL ? strtoupper($request->PRV_NOMBRE_COMERCIAL) : null,
            'PRV_DIRECCION'       => $request->PRV_DIRECCION ? strtoupper($request->PRV_DIRECCION) : null,
            'PRV_TELEFONO'        => $request->PRV_TELEFONO ?: null,
            'PRV_EMAIL'           => $request->PRV_EMAIL ? strtolower($request->PRV_EMAIL) : null,
            'PRV_CONTACTO'        => $request->PRV_CONTACTO ? strtoupper($request->PRV_CONTACTO) : null,
            'PRV_ESTADO'          => 1,
            'USR_CREA'            => $usuario,
            'FEC_CREA'            => now(),
        ]);

        return redirect()->route('proveedores.index')
            ->with('success', 'PROVEEDOR REGISTRADO CORRECTAMENTE.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'PRV_RAZON_SOCIAL' => 'required|string|max:200',
        ]);

        $proveedor = Proveedor::findOrFail($id);
        $usuario   = auth()->user()->name ?? 'SISTEMA';

        $data = [
            'PRV_RUC'             => $request->PRV_RUC ? strtoupper($request->PRV_RUC) : null,
            'PRV_RAZON_SOCIAL'    => strtoupper($request->PRV_RAZON_SOCIAL),
            'PRV_NOMBRE_COMERCIAL'=> $request->PRV_NOMBRE_COMERCIAL ? strtoupper($request->PRV_NOMBRE_COMERCIAL) : null,
            'PRV_DIRECCION'       => $request->PRV_DIRECCION ? strtoupper($request->PRV_DIRECCION) : null,
            'PRV_TELEFONO'        => $request->PRV_TELEFONO ?: null,
            'PRV_EMAIL'           => $request->PRV_EMAIL ? strtolower($request->PRV_EMAIL) : null,
            'PRV_CONTACTO'        => $request->PRV_CONTACTO ? strtoupper($request->PRV_CONTACTO) : null,
            'USR_MODI'            => $usuario,
            'FEC_MODI'            => now(),
        ];

        if ($proveedor->PRV_ESTADO == 1 && $request->PRV_ESTADO == 2) {
            $data['USR_BAJA'] = $usuario;
            $data['FEC_BAJA'] = now();
        }
        $data['PRV_ESTADO'] = $request->PRV_ESTADO ?? $proveedor->PRV_ESTADO;

        $proveedor->update($data);

        return redirect()->route('proveedores.index')
            ->with('success', 'PROVEEDOR ACTUALIZADO CORRECTAMENTE.');
    }

    public function destroy(int $id)
    {
        try {
            Proveedor::findOrFail($id)->delete();
            return redirect()->route('proveedores.index')
                ->with('success', 'PROVEEDOR ELIMINADO CORRECTAMENTE.');
        } catch (\Exception $e) {
            return redirect()->route('proveedores.index')
                ->with('error', 'No se puede eliminar el proveedor porque tiene registros asociados.');
        }
    }
}
