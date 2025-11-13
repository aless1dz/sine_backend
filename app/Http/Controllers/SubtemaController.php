<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subtema;
use App\Models\Unidad;
use Illuminate\Support\Facades\Auth;

class SubtemaController extends Controller
{
    public function index($unidad_id)
    {
        $subtemas = Subtema::where('unidad_id', $unidad_id)
            ->orderBy('numero_subtema')
            ->get();

        return response()->json($subtemas);
    }

    public function show($id)
    {
        $subtema = Subtema::find($id);

        if (!$subtema)
        {
            return response()->json(['message' => 'Subtema no encontrado'], 404);
        }

        return response()->json($subtema);
    }

    public function indexforUnity($unidad_id)
{
    $subtemas = Subtema::where('unidad_id', $unidad_id)
        ->orderBy('numero_subtema')
        ->get();

    return response()->json($subtemas);
}


    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->rols_id != 1)
        {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $request->validate([
            'unidad_id' => 'required|exists:unidades,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'numero_subtema' => 'required|integer',
        ]);
        $subtema = Subtema::create($request->only(['unidad_id', 'nombre', 'descripcion', 'numero_subtema']));

        return response()->json($subtema, 201);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->rols_id != 1)
        {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $subtema = Subtema::find($id);
        if (!$subtema)
        {
            return response()->json(['message' => 'Subtema no encontrado'], 404);
        }

        $subtema->update($request->only(['nombre', 'descripcion', 'numero_subtema']));

        return response()->json($subtema);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if ($user->rols_id != 1)
        {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $subtema = Subtema::find($id);
        if (!$subtema)
        {
            return response()->json(['message' => 'Subtema no encontrado'], 404);
        }

        $subtema->delete();

        return response()->json(['message' => 'Subtema eliminado correctamente']);
    }
}
