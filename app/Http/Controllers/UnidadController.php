<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unidad;
use Illuminate\Support\Facades\Auth;

class UnidadController extends Controller
{
    public function index($planeacion_id)
    {
        $unidades = Unidad::where('planeacion_id', $planeacion_id)
            ->with('subtemas')
            ->orderBy('numero_unidad')
            ->get();

        return response()->json($unidades);
    }

    public function show($id)
    {
        $unidad = Unidad::with('subtemas')->find($id);

        if (!$unidad) {
            return response()->json(['message' => 'Unidad no encontrada'], 404);
        }

        return response()->json($unidad);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->rols_id != 1) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'planeacion_id' => 'required|exists:planeaciones,id', // ✅ nombre correcto
            'numero_unidad' => 'required|integer',
        ]);

        $unidad = Unidad::create($request->only(['nombre', 'descripcion', 'planeacion_id', 'numero_unidad']));

        return response()->json($unidad, 201);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();

        if ($user->rols_id != 1) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $unidad = Unidad::find($id);
        if (!$unidad) {
            return response()->json(['message' => 'Unidad no encontrada'], 404);
        }

        $unidad->update($request->only(['nombre', 'descripcion', 'numero_unidad']));

        return response()->json($unidad);
    }

    public function destroy($id)
    {
        $user = Auth::user();

        if ($user->rols_id != 1) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $unidad = Unidad::find($id);
        if (!$unidad) {
            return response()->json(['message' => 'Unidad no encontrada'], 404);
        }

        $unidad->delete();

        return response()->json(['message' => 'Unidad eliminada correctamente']);
    }
}
