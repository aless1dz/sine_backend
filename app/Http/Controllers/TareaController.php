<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TareaController extends Controller
{
    public function index(Curso $curso)
    {
        $this->authorizeAcceso($curso);
        return response()->json($curso->tareas()->withCount('entregas')->latest()->get());
    }

    public function store(Request $request, Curso $curso)
    {
        $this->authorizeDocente($curso);
        abort_if((bool)$curso->archivado, 403, 'Tu profesor archivó la clase. No puedes agregar o editar nada.');
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'instrucciones' => 'nullable|string',
            'fecha_entrega' => 'nullable|date',
            'puntaje_maximo' => 'nullable|integer|min:1',
        ]);
        $tarea = $curso->tareas()->create($data + [
            'creador_id' => Auth::id(),
        ]);
        return response()->json($tarea, 201);
    }

    public function show(Curso $curso, Tarea $tarea)
    {
        $this->authorizeAcceso($curso);
        abort_unless($tarea->curso_id === $curso->id, 404);
        $userId = Auth::id();
        $esDocente = $curso->propietario_id === $userId || $curso->inscripciones()->where('user_id', $userId)->where('rol', 'docente')->exists();
        if ($esDocente) {
            return response()->json($tarea->load(['entregas.alumno', 'entregas.calificadoPor']));
        }
        // Alumno: solo su propia entrega (con datos del alumno)
        $tarea->load(['entregas' => function ($q) use ($userId) {
            $q->where('alumno_id', $userId)->with(['alumno', 'calificadoPor']);
        }]);
        return response()->json($tarea);
    }

    public function update(Request $request, Curso $curso, Tarea $tarea)
    {
        $this->authorizeDocente($curso);
        abort_if((bool)$curso->archivado, 403, 'Tu profesor archivó la clase. No puedes agregar o editar nada.');
        abort_unless($tarea->curso_id === $curso->id, 404);
        $data = $request->validate([
            'titulo' => 'sometimes|required|string|max:255',
            'instrucciones' => 'nullable|string',
            'fecha_entrega' => 'nullable|date',
            'puntaje_maximo' => 'nullable|integer|min:1',
        ]);
        $tarea->update($data);
        return response()->json($tarea);
    }

    public function destroy(Curso $curso, Tarea $tarea)
    {
        $this->authorizeDocente($curso);
        abort_if((bool)$curso->archivado, 403, 'Tu profesor archivó la clase. No puedes agregar o editar nada.');
        abort_unless($tarea->curso_id === $curso->id, 404);
        $tarea->delete();
        return response()->json(['mensaje' => 'Tarea eliminada']);
    }

    protected function authorizeAcceso(Curso $curso): void
    {
        $userId = Auth::id();
        $esMiembro = $curso->propietario_id === $userId || $curso->inscripciones()->where('user_id', $userId)->exists();
        abort_unless($esMiembro, 403, 'No autorizado');
    }

    protected function authorizeDocente(Curso $curso): void
    {
        $userId = Auth::id();
        $esDocente = $curso->propietario_id === $userId || $curso->inscripciones()->where('user_id', $userId)->where('rol', 'docente')->exists();
        abort_unless($esDocente, 403, 'No autorizado');
    }
}


