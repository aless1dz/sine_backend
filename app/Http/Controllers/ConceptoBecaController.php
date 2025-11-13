<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConceptoBeca;
use Illuminate\Support\Facades\Validator;

class ConceptoBecaController extends Controller
{

    public function index()
    {
        $conceptos = ConceptoBeca::where('campus_id', auth()->user()->campus_id)->get();
        return response()->json($conceptos);
    }

    public function show($id)
    {
        $concepto = ConceptoBeca::find($id);
        if(!$concepto) {
            return response()->json(['message' => 'Concepto no encontrado.'], 404);
        }
        return response()->json($concepto);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'activa' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo guardar el concepto.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $request->all();
        $data['campus_id'] = auth()->user()->campus_id;

        $concepto = ConceptoBeca::create($data);

        return response()->json($concepto);
    }

    public function update(Request $request, $id)
    {
        $concepto = ConceptoBeca::find($id);
        if(!$concepto) {
            return response()->json(['message' => 'Concepto no encontrado.'], 404);
        }
        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|required|string|max:255',
            'activa' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo actualizar el concepto.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $concepto->update($request->all());

        return response()->json($concepto);
    }

    public function destroy($id)
    {
        $concepto = ConceptoBeca::find($id);
        if(!$concepto) {
            return response()->json(['message' => 'Concepto no encontrado.'], 404);
        }
        $concepto->delete();

        return response()->json(['message' => 'Concepto eliminado.']);
    }

    /**
     * Cambiar estado activo/inactivo de un concepto de beca.
     */
    public function toggleActiva(Request $request, $id)
    {
        $concepto = ConceptoBeca::find($id);

        if (!$concepto) {
            return response()->json(['message' => 'Concepto no encontrado.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'activa' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $concepto->activa = $request->activa;
        $concepto->save();

        return response()->json([
            'message' => 'Estado del concepto actualizado exitosamente.',
            'data' => $concepto
        ]);
    }
}
