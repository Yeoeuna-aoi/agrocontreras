<?php

  namespace App\Http\Controllers;

  use App\Models\MedioPago;
  use Illuminate\Http\Request;

  class MedioPagoController extends Controller
  {
      public function index(Request $request)
      {
          $search  = $request->input('search');
          $perPage = (int) $request->input('per_page', 10);

          if (!in_array($perPage, [10, 25, 50, 100])) {
              $perPage = 10;
          }

          $medioPagos = MedioPago::when($search, function ($query, $search) {
              return $query->where('MPO_DESCRIPCION', 'like', '%' . $search . '%');
          })->paginate($perPage);

          return view('medio_pago.index', compact('medioPagos', 'search', 'perPage'));
      }

      public function create()
      {
          // Calcula el siguiente ID automáticamente (max + 1)
          $nextId = (MedioPago::max('MPO_ID') ?? 0) + 1;

          return view('medio_pago.create', compact('nextId'));
      }

      public function store(Request $request)
      {
          $request->validate(MedioPago::rules());

          MedioPago::create([
              'MPO_SUNAT'       => $request->MPO_SUNAT,
              'MPO_DESCRIPCION' => $request->MPO_DESCRIPCION,
              'MPO_ESTADO'      => $request->MPO_ESTADO,
          ]);

          return redirect()->route('medio_pago.index')
              ->with('success', 'Medio de pago registrado correctamente.');
      }

      public function edit($id)
      {
          $medioPago = MedioPago::findOrFail($id);
          return view('medio_pago.edit', compact('medioPago'));
      }

      public function update(Request $request, $id)
      {
          $medioPago = MedioPago::findOrFail($id);

          $rules = [
              'MPO_SUNAT'       => 'required|string|max:3',
              'MPO_DESCRIPCION' => 'required|string|max:100',
              'MPO_ESTADO'      => 'required|in:1,2',
          ];

          $request->validate($rules);

          $medioPago->update([
              'MPO_SUNAT'       => $request->MPO_SUNAT,
              'MPO_DESCRIPCION' => $request->MPO_DESCRIPCION,
              'MPO_ESTADO'      => $request->MPO_ESTADO,
          ]);

          return redirect()->route('medio_pago.index')
              ->with('success', 'Medio de pago actualizado correctamente.');
      }

      public function destroy($id)
      {
          MedioPago::destroy($id);

          return redirect()->route('medio_pago.index')
              ->with('success', 'Medio de pago eliminado correctamente.');
      }
  }
  