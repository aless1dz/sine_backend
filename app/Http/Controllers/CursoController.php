<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Inscripcion;
use App\Models\Materia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CursoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Curso::query()
            ->with(['propietario:id,name,lastname'])
            ->withCount(['tareas', 'anuncios', 'materiales'])
            ->latest();

        // Prefectura (rol 6) puede ver todos los cursos
        if ((int)($user->rols_id ?? 0) !== 6) {
            $query->where(function ($q) use ($user) {
                $q->where('propietario_id', $user->id)
                    ->orWhereIn('id', function ($sq) use ($user) {
                        $sq->select('curso_id')->from('inscripciones')->where('user_id', $user->id);
                    });
            });
        }

        $cursos = $query->get();
        return response()->json($cursos);
    }

    public function store(Request $request)
    {
    $data = $request->validate([
        'titulo' => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'seccion' => 'nullable|string|max:50',
        'ciclo_escolar_id' => 'required|exists:ciclos_escolares,id',
        'catalogo_curso_id' => 'required|exists:catalogos_cursos,id',
        'profesor_id' => 'nullable|exists:users,id',
    ]);

    $data['codigo'] = strtoupper(str()->random(7));
    $data['propietario_id'] = Auth::id();
    $curso = Curso::create($data);

    Inscripcion::firstOrCreate([
        'curso_id' => $curso->id,
        'user_id' => Auth::id(),
        'rol' => 'docente',
    ]);
    Inscripcion::create([
        'curso_id' => $curso->id,
        'user_id' => $data['profesor_id'] ?? Auth::id(),
        'rol' => 'docente',
    ]);

    return response()->json($curso, 201);
}

public function update(Request $request, Curso $curso)
{
    $this->authorizePropietario($curso);

    $data = $request->validate([
        'titulo' => 'sometimes|required|string|max:255',
        'descripcion' => 'sometimes|nullable|string',
        'seccion' => 'sometimes|nullable|string|max:50',
        'ciclo_escolar_id' => 'sometimes|required|exists:ciclos_escolares,id',
        'materia_id' => 'sometimes|required|exists:materias,id',
        'catalogos_curso_id' => 'sometimes|nullable|exists:catalogos_cursos,id',
        'profesor_id' => 'sometimes|nullable|exists:users,id',
    ]);

    $curso->update($data);
    return response()->json($curso);
}


    public function show(Curso $curso)
    {
        $this->authorizeAcceso($curso);
        return response()->json($curso->load([
            'anuncios.autor',
            'tareas.creador',
            'materiales.autor',
            'inscripciones.usuario',
            'propietario',
        ]));
    }

    public function alumnos(Curso $curso)
    {
        $this->authorizeAcceso($curso);
        $alumnos = Inscripcion::query()
            ->where('curso_id', $curso->id)
            ->where('rol', 'alumno')
            ->where('status', 1)
            ->with(['usuario:id,name,lastname'])
            ->get()
            ->map(function ($i) {
                return [
                    'id' => $i->usuario->id ?? null,
                    'name' => $i->usuario->name ?? null,
                    'lastname' => $i->usuario->lastname ?? null,
                ];
            })
            ->filter(fn ($u) => $u['id'] !== null)
            ->values();

        return response()->json($alumnos);
    }

    

    public function destroy(Curso $curso)
    {
        $this->authorizePropietario($curso);
        $curso->delete();
        return response()->json(['mensaje' => 'Curso eliminado']);
    }

    public function archivar(Curso $curso)
    {
        $this->authorizePropietario($curso);
        $curso->update(['archivado' => true]);
        return response()->json(['mensaje' => 'Curso archivado']);
    }

    public function restaurar(Curso $curso)
    {
        $this->authorizePropietario($curso);
        $curso->update(['archivado' => false]);
        return response()->json(['mensaje' => 'Curso restaurado']);
    }

    public function unirsePorCodigo(Request $request)
{
    $data = $request->validate([
        'codigo' => 'required|string',
    ]);

    $curso = Curso::where('codigo', strtoupper($data['codigo']))->first();
    abort_if(! $curso, 404, 'Código inválido');

    $user = Auth::user();
    $user->loadMissing('rol');
    $rolId = $user?->rol?->id ?? null;
    abort_if(!in_array($rolId, [2, 3]), 403, 'Solo profesores y alumnos pueden unirse por código');

    $rolInscripcion = $rolId === 2 ? 'docente' : 'alumno';

    Inscripcion::firstOrCreate([
        'curso_id' => $curso->id,
        'user_id' => Auth::id(),
    ], [
        'rol' => $rolInscripcion,
    ]);

    return response()->json($curso);
}

    protected function authorizeAcceso(Curso $curso): void
    {
        $userId = Auth::id();
        $user = Auth::user();
        // Prefectura (rol 6) tiene acceso de solo lectura a los cursos
        if ((int)($user->rols_id ?? 0) === 6) {
            return;
        }
        $esMiembro = $curso->propietario_id === $userId || Inscripcion::where('curso_id', $curso->id)->where('user_id', $userId)->exists();
        abort_unless($esMiembro, 403, 'No autorizado');
    }

    protected function authorizePropietario(Curso $curso): void
    {
        abort_unless($curso->propietario_id === Auth::id(), 403, 'No autorizado');
    }

}


