<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
{
    public function index(Curso $curso)
    {
        $this->authorizeAcceso($curso);
        return response()->json($curso->materiales()->with('autor')->latest()->get());
    }

    public function store(Request $request, Curso $curso)
    {
        $this->authorizeDocente($curso);
        abort_if((bool)$curso->archivado, 403, 'Tu profesor archivó la clase. No puedes agregar o editar nada.');
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'archivo_path' => 'nullable|string',
            'url' => 'nullable|url',
        ]);
        $mat = $curso->materiales()->create($data + ['autor_id' => Auth::id()]);
        return response()->json($mat->load('autor'), 201);
    }

    public function destroy(Curso $curso, Material $material)
    {
        $this->authorizeDocente($curso);
        abort_if((bool)$curso->archivado, 403, 'Tu profesor archivó la clase. No puedes agregar o editar nada.');
        abort_unless($material->curso_id === $curso->id, 404);
        $material->delete();
        return response()->json(['mensaje' => 'Material eliminado']);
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


