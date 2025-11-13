<?php

namespace App\Http\Controllers;

use App\Models\CatalogoCurso;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CatalogosCursosController extends Controller
{
    public function index()
    {
      //  $user = Auth::user();
$query = CatalogoCurso::query()
    ->with([
        'materia:id,nombre,codigo',
        'planeacion:id,nombre'
    ])
    ->latest();
        $catalogos = $query->get();
        return response()->json($catalogos);
    }

    public function show($id)
    {
        return CatalogoCurso::findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'planeacion_id' => 'required|integer|exists:planeaciones,id',
            'materia_id' => 'required|integer|exists:materias,id',
        ]);

        return CatalogoCurso::create($validated);
    }

    public function update(Request $request, $id)
    {
        $catalogo = CatalogoCurso::findOrFail($id);
        $validated = $request->validate([
            'titulo' => 'sometimes|required|string|max:255',
            'descripcion' => 'sometimes|nullable|string',
            'planeacion_id' => 'sometimes|required|integer|exists:planeaciones,id',
            'materia_id' => 'sometimes|required|integer|exists:materias,id',
        ]);

        $catalogo->update($validated);
        return $catalogo;
    }

    public function destroy($id)
    {
        $catalogo = CatalogoCurso::findOrFail($id);
        $catalogo->delete();

        return response()->json(['message' => 'Eliminado correctamente']);
    }
}