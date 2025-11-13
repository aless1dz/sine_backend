<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nivel;
use Illuminate\Support\Facades\Validator;

class NivelController extends Controller
{
    public function index()
    {
        $niveles = Nivel::where('campus_id', auth()->user()->campus_id)->get();
        return response()->json($niveles);
    }

    public function show($id)
    {
        $nivel = Nivel::find($id);
        if(!$nivel) {
            return response()->json(['message' => 'Nivel no encontrado.'], 404);
        }
        return response()->json($nivel);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'activo' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo guardar el nivel.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $request->all();
        $data['campus_id'] = auth()->user()->campus_id;

        $nivel = Nivel::create($data);
        return response()->json($nivel);
    }

    public function update(Request $request, $id)
    {
        $nivel = Nivel::where('campus_id', auth()->user()->campus_id)->findOrFail($id);
        if(!$nivel) {
            return response()->json(['message' => 'Nivel no encontrado.'], 404);
        }
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'activo' => 'required|boolean',
        ]);

        
        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo actualizar el nivel.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $nivel->update($request->all());

        return response()->json($nivel);
    }

    public function destroy($id)
    {
        $nivel = Nivel::find($id);
        if(!$nivel) {
            return response()->json(['message' => 'Nivel no encontrado.'], 404);
        }
        $nivel->delete();

        return response()->json(['message' => 'Nivel eliminado.']);
    }

}
