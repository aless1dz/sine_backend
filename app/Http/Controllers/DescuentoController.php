<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Descuento;
use Illuminate\Support\Facades\Validator;

class DescuentoController extends Controller
{
    public function index()
    {
        $descuentos = Descuento::all();
        return response()->json($descuentos);
    }

    public function show($id)
    {
        $descuento = Descuento::find($id);
        if(!$descuento) {
            return response()->json(['message' => 'Descuento no encontrado.'], 404);
        }
        return response()->json($descuento);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alumno_id' => 'required|integer|exists:users,id',
            'nivel_id' => 'required|integer|exists:niveles,id',
            'grado_grupo' => 'nullable|string|max:255',
            'ciclo_escolar_id' => 'required|integer|exists:ciclos_escolares,id',
            'tipo' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0',
            'motivo_descuento_id' => 'nullable|integer|exists:motivos_descuento,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo guardar el descuento.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $descuento = Descuento::create($request->all());

        return response()->json($descuento);
    }

    public function update(Request $request, $id)
    {
        $descuento = Descuento::find($id);
        if(!$descuento) {
            return response()->json(['message' => 'Descuento no encontrado.'], 404);
        }
        $validator = Validator::make($request->all(), [
            'alumno_id' => 'required|integer|exists:users,id',
            'nivel_id' => 'required|integer|exists:niveles,id',
            'grado_grupo' => 'nullable|string|max:255',
            'ciclo_escolar_id' => 'required|integer|exists:ciclos_escolares,id',
            'tipo' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0',
            'motivo_descuento_id' => 'nullable|integer|exists:motivos_descuento,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo actualizar el descuento.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $descuento->update($request->all());

        return response()->json($descuento);
    }

    public function destroy($id)
    {
        $descuento = Descuento::find($id);
        if(!$descuento) {
            return response()->json(['message' => 'Descuento no encontrado.'], 404);
        }
        $descuento->delete();

        return response()->json(['message' => 'Descuento eliminado.']);
    }
}

