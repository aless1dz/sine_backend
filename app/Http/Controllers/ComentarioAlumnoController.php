<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComentarioAlumno;
use Illuminate\Support\Facades\Validator;

class ComentarioAlumnoController extends Controller
{
    /**
     * Listar comentarios de alumnos
     */
    public function index(Request $request)
    {
        $query = ComentarioAlumno::with(['alumno', 'usuario']);

        if ($request->has('alumno_id')) {
            $query->where('alumno_id', $request->alumno_id);
        }

        $comentarios = $query->orderBy('created_at', 'desc')->get();
        return response()->json($comentarios);
    }

    /**
     * Mostrar un comentario
     */
    public function show($id)
    {
        $comentario = ComentarioAlumno::with(['alumno', 'usuario'])->find($id);

        if (!$comentario) {
            return response()->json(['message' => 'Comentario no encontrado.'], 404);
        }

        return response()->json($comentario);
    }

    /**
     * Crear un nuevo comentario
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alumno_id' => 'required|exists:users,id',
            'comentario' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $comentario = ComentarioAlumno::create([
            'alumno_id' => $request->alumno_id,
            'user_id' => $request->user()->id,
            'comentario' => $request->comentario,
            'campus_id' => $request->user()->campus_id,
        ]);

        return response()->json([
            'message' => 'Comentario creado exitosamente.',
            'data' => $comentario->load(['alumno', 'usuario'])
        ], 201);
    }

    /**
     * Actualizar un comentario
     */
    public function update(Request $request, $id)
    {
        $comentario = ComentarioAlumno::find($id);

        if (!$comentario) {
            return response()->json(['message' => 'Comentario no encontrado.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'comentario' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $comentario->update($validator->validated());

        return response()->json([
            'message' => 'Comentario actualizado exitosamente.',
            'data' => $comentario->load(['alumno', 'usuario'])
        ]);
    }

    /**
     * Eliminar un comentario
     */
    public function destroy($id)
    {
        $comentario = ComentarioAlumno::find($id);

        if (!$comentario) {
            return response()->json(['message' => 'Comentario no encontrado.'], 404);
        }

        $comentario->delete();

        return response()->json(['message' => 'Comentario eliminado exitosamente.']);
    }
}
