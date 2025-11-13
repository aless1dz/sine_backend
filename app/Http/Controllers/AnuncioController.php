<?php

namespace App\Http\Controllers;

use App\Models\Anuncio;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnuncioController extends Controller
{
    public function index(Curso $curso)
    {
        $this->authorizeAcceso($curso);
        return response()->json($curso->anuncios()->with('autor')->latest()->get());
    }

    public function store(Request $request, Curso $curso)
    {
        $this->authorizeDocente($curso);
        abort_if((bool)$curso->archivado, 403, 'Tu profesor archivó la clase. No puedes agregar o editar nada.');
        $data = $request->validate([
            'contenido' => 'required|string',
        ]);
        $anuncio = $curso->anuncios()->create($data + ['autor_id' => Auth::id()]);
        return response()->json($anuncio->load('autor'), 201);
    }

    public function destroy(Curso $curso, Anuncio $anuncio)
    {
        $this->authorizeDocente($curso);
        abort_if((bool)$curso->archivado, 403, 'Tu profesor archivó la clase. No puedes agregar o editar nada.');
        abort_unless($anuncio->curso_id === $curso->id, 404);
        $anuncio->delete();
        return response()->json(['mensaje' => 'Anuncio eliminado']);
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


