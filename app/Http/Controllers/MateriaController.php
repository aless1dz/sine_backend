<?php

namespace App\Http\Controllers;

use App\Models\CicloEscolar;
use App\Models\Materia;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    public function index()
    {
        $materias = Materia::all();
        return response()->json($materias);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:100|unique:materias,codigo',
        ]);

        $materia = Materia::create($data);
        return response()->json($materia, 201);
    }
    public function delete($id)
    {
        $materia = Materia::find($id);
        if (!$materia) {
            return response()->json(['message' => 'Materia no encontrada'], 404);
        }
        $materia->delete();
        return response()->json(['message' => 'Materia eliminada']);
    }
    public function update($id)
    {
        $materia = Materia::find($id);
        if (!$materia) {
            return response()->json(['message' => 'Materia no encontrada'], 404);
        }
        $data = request()->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'codigo' => 'sometimes|required|string|max:100|unique:materias,codigo,' . $id,
        ]);
        $materia->update($data);
        return response()->json($materia);
    }

    //ciclo escolar

    public function indexCicloEscolar()
    {
        //traete todos los ciclos escolares
        $ciclos = CicloEscolar::all();
        return response()->json($ciclos);
    }

}
