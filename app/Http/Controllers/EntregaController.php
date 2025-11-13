<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Entrega;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EntregaController extends Controller
{
    public function store(Request $request, Curso $curso, Tarea $tarea)
    {
        $this->authorizeAlumno($curso);
        abort_if((bool)$curso->archivado, 403, 'Tu profesor archivó la clase. No puedes agregar o editar nada.');
        abort_unless($tarea->curso_id === $curso->id, 404);

        $data = $request->validate([
            'descripcion' => 'nullable|string',
            'enlace' => 'nullable|url',
            'archivo' => 'nullable|file|max:10240|mimes:pdf,jpg,jpeg,png,gif,doc,docx,xls,xlsx,ppt,pptx,txt,zip,rar,mp4',
        ]);

        $archivoPath = null;
        if ($request->hasFile('archivo')) {
            $archivoPath = $request->file('archivo')->store('entregas', 'public');
        }

        $entrega = Entrega::updateOrCreate(
            ['tarea_id' => $tarea->id, 'alumno_id' => Auth::id()],
            [
                'descripcion' => $data['descripcion'] ?? null,
                'enlace' => $data['enlace'] ?? null,
                'archivo_path' => $archivoPath,
                'entregado_en' => now(),
                // Al volver a entregar, limpiar calificación anterior
                'calificacion' => null,
                'retroalimentacion' => null,
                'calificado_por_id' => null,
            ]
        );

        return response()->json($entrega, 201);
    }

    public function calificar(Request $request, Curso $curso, Tarea $tarea, Entrega $entrega)
    {
        // Solo el propietario (creador) del curso puede calificar
        abort_unless($curso->propietario_id === Auth::id(), 403, 'Solo el propietario puede calificar');
        abort_if((bool)$curso->archivado, 403, 'Tu profesor archivó la clase. No puedes agregar o editar nada.');
        abort_unless($tarea->curso_id === $curso->id && $entrega->tarea_id === $tarea->id, 404);

        $data = $request->validate([
            'calificacion' => 'required|integer|min:0',
            'retroalimentacion' => 'nullable|string',
        ]);

        $entrega->update($data + ['calificado_por_id' => Auth::id()]);
        return response()->json($entrega);
    }

    public function deshacerEntrega(Request $request, Curso $curso, Tarea $tarea): \Illuminate\Http\JsonResponse
    {
        $userId = Auth::id();
        $this->authorizeAlumno($curso);
        abort_if((bool)$curso->archivado, 403, 'Tu profesor archivó la clase. No puedes agregar o editar nada.');
        abort_unless($tarea->curso_id === $curso->id, 404);

        $entrega = Entrega::where('tarea_id', $tarea->id)->where('alumno_id', $userId)->first();
        if ($entrega) {
            $entrega->update([
                'entregado_en' => null,
                'descripcion' => null,
                'archivo_path' => null,
                'enlace' => null,
                // Limpiar calificación y retroalimentación al deshacer
                'calificacion' => null,
                'retroalimentacion' => null,
                'calificado_por_id' => null,
            ]);
        }
        return response()->json(['ok' => true]);
    }

    public function show(Curso $curso, Tarea $tarea, Entrega $entrega)
    {
        $userId = Auth::id();
        $esMiembro = $curso->propietario_id === $userId || $curso->inscripciones()->where('user_id', $userId)->exists();
        abort_unless($esMiembro, 403);
        abort_unless($tarea->curso_id === $curso->id && $entrega->tarea_id === $tarea->id, 404);

        return response()->json($entrega->load(['alumno:id,name,lastname', 'calificadoPor:id,name,lastname']));
    }

    protected function authorizeAlumno(Curso $curso): void
    {
        $userId = Auth::id();
        $esAlumno = $curso->inscripciones()->where('user_id', $userId)->where('rol', 'alumno')->exists();
        abort_unless($esAlumno, 403, 'No autorizado');
    }

    protected function authorizeDocente(Curso $curso): void
    {
        $userId = Auth::id();
        $esDocente = $curso->propietario_id === $userId || $curso->inscripciones()->where('user_id', $userId)->where('rol', 'docente')->exists();
        abort_unless($esDocente, 403, 'No autorizado');
    }
}


