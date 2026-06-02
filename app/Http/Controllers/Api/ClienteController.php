<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Cliente::with('estadoCivil')
            ->where('CLI_ESTADO', '!=', 2);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('CLI_NRODOC', 'like', "%$s%")
                  ->orWhere('CLI_NOMBRES', 'like', "%$s%")
                  ->orWhere('CLI_APELLIDOS', 'like', "%$s%")
                  ->orWhere('CLI_RAZONSOCIAL', 'like', "%$s%");
            });
        }

        return response()->json($query->orderByDesc('CLI_ID')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'CLI_TIPODOC'  => 'required|in:1,6',
            'CLI_NRODOC'   => 'required|string|unique:glb_clientes,CLI_NRODOC',
            'CLI_NOMBRES'  => 'required|string|max:100',
        ]);

        $cliente = Cliente::create($request->all());

        return response()->json(['message' => 'Cliente creado', 'data' => $cliente], 201);
    }

    public function show($id)
    {
        $cliente = Cliente::with('estadoCivil')->findOrFail($id);
        return response()->json($cliente);
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        $request->validate([
            'CLI_NRODOC' => 'sometimes|string|unique:glb_clientes,CLI_NRODOC,' . $id . ',CLI_ID',
            'CLI_NOMBRES' => 'sometimes|string|max:100',
        ]);

        $cliente->update($request->all());

        return response()->json(['message' => 'Cliente actualizado', 'data' => $cliente]);
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->update(['CLI_ESTADO' => 2]);

        return response()->json(['message' => 'Cliente eliminado']);
    }
}
