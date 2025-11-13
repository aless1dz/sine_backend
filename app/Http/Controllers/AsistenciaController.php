<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Curso;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AsistenciaController extends Controller
{
    public function index(Request $request)
    {
        $query = Asistencia::query()
            ->with([
                'alumno:id,name,lastname', 
                'profesor:id,name,lastname',
                'curso:id,titulo'
            ])
            ->latest('fecha');

        if ($request->filled('curso_id')) {
            $query->where('curso_id', (int) $request->integer('curso_id'));
        }
        if ($request->filled('fecha')) {
            $query->whereDate('fecha', $request->date('fecha'));
        }
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->string('tipo'));
        }

        return response()->json($query->paginate(20));
    }

    public function upsert(Request $request, Curso $curso)
    {
        // Prefectura o miembros del curso
        $this->authorizeAcceso($curso);

        $data = $request->validate([
            'fecha' => 'required|date',
            'tipo' => 'sometimes|in:alumno,profesor', // Opcional, por defecto 'alumno' para compatibilidad
            'items' => 'required|array|min:1',
            'items.*.estado' => 'required|in:presente,ausente,retardo',
            'items.*.observaciones' => 'nullable|string',
        ]);

        // Por defecto, si no se especifica el tipo, asumir que es para alumnos (compatibilidad)
        $tipo = $data['tipo'] ?? 'alumno';

        // Validar según el tipo
        if ($tipo === 'alumno') {
            $request->validate([
                'items.*.alumno_id' => 'required|exists:users,id',
            ]);
        } else {
            $request->validate([
                'items.*.profesor_id' => 'required|exists:users,id',
            ]);
        }

        $fecha = $data['fecha'];
        $result = [];
        
        foreach ($data['items'] as $it) {
            $where = [
                'curso_id' => $curso->id,
                'tipo' => $tipo,
                'fecha' => $fecha,
            ];
            
            if ($tipo === 'alumno') {
                $where['alumno_id'] = $it['alumno_id'];
            } else {
                $where['profesor_id'] = $it['profesor_id'];
            }

            $update = [
                'estado' => $it['estado'],
                'observaciones' => $it['observaciones'] ?? null,
                'tomado_por_id' => Auth::id(),
                'campus_id' => Auth::user()->campus_id ?? $curso->campus_id ?? 1,
            ];

            if ($tipo === 'alumno') {
                $update['alumno_id'] = $it['alumno_id'];
                $update['profesor_id'] = null;
            } else {
                $update['profesor_id'] = $it['profesor_id'];
                $update['alumno_id'] = null;
            }

            $row = Asistencia::updateOrCreate($where, $update);
            $result[] = $row;
        }

        return response()->json($result);
    }
    
    /**
     * Registrar asistencias de profesores (solo prefectura)
     */
    public function upsertProfesores(Request $request, Curso $curso)
    {
        // Solo prefectura puede registrar asistencias de profesores
        $user = Auth::user();
        if ((int)($user->rols_id ?? 0) !== 6) {
            abort(403, 'Solo prefectura puede registrar asistencias de profesores');
        }

        $data = $request->validate([
            'fecha' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.profesor_id' => 'required|exists:users,id',
            'items.*.estado' => 'required|in:presente,ausente,retardo',
            'items.*.observaciones' => 'nullable|string',
        ]);

        $fecha = $data['fecha'];
        $result = [];
        
        foreach ($data['items'] as $it) {
            $row = Asistencia::updateOrCreate(
                [
                    'curso_id' => $curso->id,
                    'tipo' => 'profesor',
                    'profesor_id' => $it['profesor_id'],
                    'fecha' => $fecha,
                ],
                [
                    'alumno_id' => null,
                    'estado' => $it['estado'],
                    'observaciones' => $it['observaciones'] ?? null,
                    'tomado_por_id' => Auth::id(),
                    'campus_id' => Auth::user()->campus_id ?? $curso->campus_id ?? 1,
                ]
            );
            $result[] = $row->load('profesor:id,name,lastname');
        }

        return response()->json($result);
    }
    
    /**
     * Obtener profesores de un curso para registrar asistencia
     */
    public function profesoresCurso(Curso $curso)
    {
        // Solo prefectura puede ver esta lista
        $user = Auth::user();
        if ((int)($user->rols_id ?? 0) !== 6) {
            abort(403, 'Solo prefectura puede acceder a esta información');
        }

        $profesores = \App\Models\Inscripcion::where('curso_id', $curso->id)
            ->where('rol', 'docente')
            ->with('usuario:id,name,lastname,email')
            ->get()
            ->map(function ($inscripcion) {
                return $inscripcion->usuario;
            })
            ->filter();

        // También incluir el profesor asignado al curso
        if ($curso->profesor_id) {
            $profesorAsignado = User::find($curso->profesor_id);
            if ($profesorAsignado && !$profesores->contains('id', $profesorAsignado->id)) {
                $profesores->push($profesorAsignado);
            }
        }

        return response()->json($profesores->values());
    }

    protected function authorizeAcceso(Curso $curso): void
    {
        $user = Auth::user();
        if ((int)($user->rols_id ?? 0) === 6) {
            return; // prefectura
        }
        $userId = Auth::id();
        $esMiembro = $curso->propietario_id === $userId || \App\Models\Inscripcion::where('curso_id', $curso->id)->where('user_id', $userId)->exists();
        abort_unless($esMiembro, 403, 'No autorizado');
    }
}


