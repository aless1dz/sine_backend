<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Planeacion;
use Illuminate\Support\Facades\Auth;

class PlaneacionController extends Controller
{

    public function index()
    {
         $user = Auth::user();

        if ($user->rols_id == 1) {
            $planeaciones = Planeacion::with('unidades.subtemas')->get();
        } else {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        return response()->json($planeaciones);
    }


    public function show($id)
    {
        $planeacion = Planeacion::with('unidades.subtemas')->find($id);

        if (!$planeacion) {
            return response()->json(['message' => 'Planeación no encontrada'], 404);
        }

        return response()->json($planeacion);
    }

    // Crear planeación
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->rols_id != 1) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $planeacion = Planeacion::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
        ]);

        return response()->json($planeacion, 201);
    }

    
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->rols_id != 1) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $planeacion = Planeacion::find($id);
        if (!$planeacion) {
            return response()->json(['message' => 'Planeación no encontrada'], 404);
        }

        $planeacion->update($request->only(['nombre', 'descripcion']));

        return response()->json($planeacion);
    }

    // Eliminar planeación
    public function destroy($id)
    {
        $user = Auth::user();
        if ($user->rols_id != 1) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $planeacion = Planeacion::find($id);
        if (!$planeacion) {
            return response()->json(['message' => 'Planeación no encontrada'], 404);
        }

        $planeacion->delete();

        return response()->json(['message' => 'Planeación eliminada correctamente']);
    }

          public function getPlanificacionesForClass($classId)
{ 
    $user = Auth::user();
    if ($user->rols_id != 2) {
        return response()->json(['message' => 'No autorizado'], 403);
    }

    $planeaciones = Planeacion::whereHas('clases', function ($query) use ($classId) {
        $query->where('id', $classId);
    })->with('unidades.subtemas')->get();

    if ($planeaciones->isEmpty()) {
        return response()->json(['message' => 'No se encontraron planificaciones para la clase especificada'], 404);
    }

    return response()->json($planeaciones);
}

}
