<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Curso;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{
    public function index(Curso $curso, Tarea $tarea)
    {
        $userId = Auth::id();
        $esMiembro = $curso->propietario_id === $userId || $curso->inscripciones()->where('user_id', $userId)->exists();
        abort_unless($esMiembro, 403);
        abort_unless($tarea->curso_id === $curso->id, 404);

        $comentarios = Comentario::where('tarea_id', $tarea->id)
            ->where('status', 1)
            ->with('autor:id,name,lastname')
            ->latest()
            ->get();

        return response()->json($comentarios);
    }

    public function store(Request $request, Curso $curso, Tarea $tarea)
    {
        $userId = Auth::id();
        $esMiembro = $curso->propietario_id === $userId || $curso->inscripciones()->where('user_id', $userId)->exists();
        abort_unless($esMiembro, 403);
        abort_if((bool)$curso->archivado, 403, 'Curso archivado');
        abort_unless($tarea->curso_id === $curso->id, 404);

        $data = $request->validate([
            'contenido' => 'required|string|min:1',
        ]);

        $comentario = Comentario::create([
            'tarea_id' => $tarea->id,
            'autor_id' => $userId,
            'contenido' => $data['contenido'],
            'status' => 1,
        ]);

        return response()->json($comentario->load('autor:id,name,lastname'), 201);
    }

    public function destroy(Curso $curso, Tarea $tarea, Comentario $comentario)
    {
        $userId = Auth::id();
        $esPropietarioComentario = $comentario->autor_id === $userId;
        $esPropietarioCurso = $curso->propietario_id === $userId;
        abort_unless($tarea->curso_id === $curso->id && $comentario->tarea_id === $tarea->id, 404);
        abort_unless($esPropietarioComentario || $esPropietarioCurso, 403);
        $comentario->update(['status' => 0]);
        return response()->json(['ok' => true]);
    }
}


