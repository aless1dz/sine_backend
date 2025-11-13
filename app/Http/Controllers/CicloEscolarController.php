<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CicloEscolar;
use App\Models\Nivel;

class CicloEscolarController extends Controller
{
    public function show($id)
    {
        $ciclo = CicloEscolar::findOrFail($id);
        return response()->json($ciclo);
    }
    public function index()
    {
        $ciclos = CicloEscolar::with('nivel')->get();

        return response()->json($ciclos);
    }

    public function store(Request $request)
    {
        $ciclo = new CicloEscolar();
        $ciclo->nombre = $request->nombre;
        $ciclo->tipo = $request->tipo;
        $ciclo->fecha_inicio = $request->fecha_inicio;
        $ciclo->fecha_fin = $request->fecha_fin;
        $ciclo->status = $request->status;
        $ciclo->save();

        return response()->json($ciclo);
    }

    public function update(Request $request, $id)
    {
        $ciclo = CicloEscolar::findOrFail($id);
        $ciclo->nombre = $request->nombre;
        $ciclo->tipo = $request->tipo;
        $ciclo->fecha_inicio = $request->fecha_inicio;
        $ciclo->fecha_fin = $request->fecha_fin;
        $ciclo->status = $request->status;
        $ciclo->save();

        return response()->json($ciclo);
    }

    public function destroy($id)
    {
        $ciclo = CicloEscolar::findOrFail($id);
        $ciclo->delete();

        return response()->json(['message' => 'Ciclo eliminado.']);
    }
}
