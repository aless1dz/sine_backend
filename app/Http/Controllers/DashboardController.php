<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use App\Models\Tarea;
use App\Models\Curso;
use App\Models\Entrega;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $user = Auth::user();
        if ($user) {
            $user->loadMissing('rol');
        }
        $roleName = $user && $user->rol ? ($user->rol->name ?? $user->rol->nombre ?? 'Sin rol') : 'Invitado';

        return response()->json([
            'now' => now()->toIso8601String(),
            'user' => $user,
            'role' => $roleName,
            'message' => 'Bienvenido al dashboard',
        ]);
    }

    public function pendientes(): JsonResponse
    {
        $userId = Auth::id();
        // Tareas de cursos donde el usuario es miembro (docente o alumno), curso activo y tarea activa
        $tareas = Tarea::query()
            ->select(['tareas.*'])
            ->where('status', 1)
            ->where(function ($q) use ($userId) {
                // Como alumno: cursos activos donde es alumno
                $q->whereHas('curso', function ($qc) use ($userId) {
                    $qc->where('archivado', false)
                       ->whereHas('inscripciones', function ($qi) use ($userId) {
                           $qi->where('user_id', $userId)->where('rol', 'alumno');
                       });
                })
                // O como docente/propietario: tareas creadas por mí en cursos activos donde soy docente o propietario
                ->orWhere(function ($q2) use ($userId) {
                    $q2->where('creador_id', $userId)
                       ->whereHas('curso', function ($qc2) use ($userId) {
                           $qc2->where('archivado', false)
                               ->where(function ($qq) use ($userId) {
                                   $qq->where('propietario_id', $userId)
                                      ->orWhereHas('inscripciones', function ($qi2) use ($userId) {
                                          $qi2->where('user_id', $userId)->where('rol', 'docente');
                                      });
                               });
                       });
                });
            })
            ->with('curso:id,titulo,seccion')
            ->withCount(['entregas as mi_entrega_count' => function ($q) use ($userId) {
                $q->where('alumno_id', $userId)->whereNotNull('entregado_en');
            }])
            ->orderByRaw('CASE WHEN fecha_entrega IS NULL THEN 1 ELSE 0 END, fecha_entrega ASC')
            ->get();

        return response()->json($tareas);
    }
}


