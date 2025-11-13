<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beca;
use Illuminate\Support\Facades\Validator;
use App\Models\Nivel;

class BecaController extends Controller
{
    /**
     * Listar todas las becas con sus relaciones.
     */
    public function index()
    {
        $becas = Beca::with(['alumno', 'conceptoBeca', 'cicloEscolar', 'nivel'])
            ->whereHas('nivel', function($query) {
                $query->where('campus_id', auth()->user()->campus_id);
            })
            ->get();

        return response()->json(['data' => $becas]);
    }

    /**
     * Mostrar una beca específica.
     */
    public function show($id)
    {
        $beca = Beca::with(['alumno', 'conceptoBeca', 'cicloEscolar', 'nivel'])->find($id);

        if (!$beca) {
            return response()->json(['message' => 'Beca no encontrada.'], 404);
        }

        return response()->json($beca);
    }

    /**
     * Crear una nueva beca.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alumno_id' => 'required|exists:users,id',
            'concepto_becas_id' => 'nullable|exists:conceptos_beca,id',
            'ciclo_escolar_id' => 'nullable|exists:ciclos_escolares,id',
            'nivel_id' => 'required|exists:niveles,id',
            'porcentaje' => 'required|numeric|min:0|max:100',
            'comentario' => 'nullable|string',
            'activa' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verificar que el nivel pertenece al campus del usuario
        $nivel = Nivel::where('id', $request->nivel_id)
            ->where('campus_id', auth()->user()->campus_id)
            ->first();

        if (!$nivel) {
            return response()->json(['message' => 'El nivel no pertenece a su campus'], 422);
        }

        $data = $validator->validated();
        $data['campus_id'] = auth()->user()->campus_id;

        $beca = Beca::create($data);

        return response()->json([
            'message' => 'Beca creada exitosamente.',
            'data' => $beca
        ], 201);
    }

    /**
     * Actualizar una beca existente.
     */
    public function update(Request $request, $id)
    {
        $beca = Beca::whereHas('nivel', function($query) {
            $query->where('campus_id', auth()->user()->campus_id);
        })->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'alumno_id' => 'sometimes|required|exists:users,id',
            'concepto_becas_id' => 'sometimes|nullable|exists:conceptos_beca,id',
            'ciclo_escolar_id' => 'sometimes|nullable|exists:ciclos_escolares,id',
            'nivel_id' => 'sometimes|required|exists:niveles,id',
            'porcentaje' => 'sometimes|required|numeric|min:0|max:100',
            'comentario' => 'sometimes|nullable|string',
            'activa' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verificar que el nuevo nivel pertenece al campus
        if ($request->has('nivel_id')) {
            $nivel = Nivel::where('id', $request->nivel_id)
                ->where('campus_id', auth()->user()->campus_id)
                ->first();

            if (!$nivel) {
                return response()->json(['message' => 'El nivel no pertenece a su campus'], 422);
            }
        }

        $data = $request->all();
        $data['campus_id'] = auth()->user()->campus_id;

        $beca->update($data);

        return response()->json([
            'message' => 'Beca actualizada exitosamente.',
            'data' => $beca
        ]);
    }

    /**
     * Eliminar una beca.
     */
    public function destroy($id)
    {
        $beca = Beca::whereHas('nivel', function($query) {
            $query->where('campus_id', auth()->user()->campus_id);
        })->findOrFail($id);

        $beca->delete();

        return response()->json(['message' => 'Beca eliminada exitosamente.']);
    }

    /**
     * Cambiar estado activo/inactivo de una beca.
     */
    public function toggleActiva(Request $request, $id)
    {
        $beca = Beca::find($id);

        if (!$beca) {
            return response()->json(['message' => 'Beca no encontrada.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'activa' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $beca->activa = $request->activa;
        $beca->save();

        return response()->json([
            'message' => 'Estado de beca actualizado exitosamente.',
            'data' => $beca->load(['alumno', 'conceptoBeca', 'cicloEscolar', 'nivel'])
        ]);
    }
}
