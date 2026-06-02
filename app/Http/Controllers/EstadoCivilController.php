<?php

namespace App\Http\Controllers;

use App\Models\EstadoCivil;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class EstadoCivilController extends Controller
{
    public function index(Request $request): View
    {
        $search  = $request->input('search');
        $perPage = (int) $request->input('per_page', 10);

        // Permitir solo valores válidos de paginación
        if (! in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $estadoCiviles = EstadoCivil::when($search, function ($query, $search) {
            return $query->where('ETC_DESCRIPCION', 'like', '%' . $search . '%');
        })
        ->orderBy('ETC_ID', 'desc')
        ->paginate($perPage);

        return view('estado_civil.index', compact('estadoCiviles', 'search', 'perPage'));
    }

    public function create(): View
    {
        return view('estado_civil.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(EstadoCivil::rules());

        EstadoCivil::create([
            'ETC_DESCRIPCION' => trim($request->ETC_DESCRIPCION),
            'ETC_ESTADO'      => $request->ETC_ESTADO,
        ]);

        return redirect()->route('estado_civil.index')
                         ->with('success', 'Estado Civil registrado correctamente.');
    }

    public function edit(int $id): View
    {
        $estadoCivil = EstadoCivil::findOrFail($id);
        return view('estado_civil.edit', compact('estadoCivil'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $request->validate(EstadoCivil::rules($id));

        $estadoCivil = EstadoCivil::findOrFail($id);
        $estadoCivil->update([
            'ETC_DESCRIPCION' => trim($request->ETC_DESCRIPCION),
            'ETC_ESTADO'      => $request->ETC_ESTADO,
        ]);

        return redirect()->route('estado_civil.index')
                         ->with('success', 'Estado Civil actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            EstadoCivil::destroy($id);
            return redirect()->route('estado_civil.index')
                             ->with('success', 'Estado Civil eliminado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('estado_civil.index')
                             ->with('error', 'No se puede eliminar: el registro está en uso.');
        }
    }
}
