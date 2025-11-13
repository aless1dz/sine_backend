<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CalificacionesController extends Controller
{
    public function kardex($alumno_id)
    {
        $alumno = DB::table('users as u')
            ->select([
                'u.id as alumno_id',
                DB::raw('CONCAT(u.name, " ", u.lastname) as nombre_completo'),
                'u.matricula',
                'car.nombre as carrera',
                'cam.nombre as campus'
            ])
            ->leftJoin('carreras as car', 'car.id', '=', 'u.carrera_id')
            ->leftJoin('campus as cam', 'cam.id', '=', 'u.campus_id')
             ->where('u.id', $alumno_id)
            ->where('u.rols_id', 3)  
            ->first();

        if (!$alumno) {
            return response()->json([
                'message' => 'Alumno no encontrado o no es un alumno válido'
            ], 404);
        }

        $cursos = DB::table('ciclos_escolares as ce')
            ->select([
                'ce.id as ciclo_id',
                'ce.nombre as ciclo_escolar',
                'ce.fecha_inicio',
                'ce.fecha_fin',
                'm.nombre as materia',
                'm.codigo as clave_materia',
                DB::raw('ROUND(AVG(cal.calificacion), 2) as calificacion_final'),
                DB::raw('COUNT(DISTINCT cal.id) as total_evaluaciones')
            ])
            ->join('cursos as cur', 'cur.ciclo_escolar_id', '=', 'ce.id')
            ->join('inscripciones as ins', 'ins.curso_id', '=', 'cur.id')
            ->join('materias as m', 'm.id', '=', 'cur.materia_id')
            ->leftJoin('calificaciones as cal', function ($join) {
                $join->on('cal.alumno_id', '=', 'ins.user_id')
                     ->on('cal.curso_id', '=', 'cur.id');
            })
            ->where('ins.user_id', $alumno_id)
            ->groupBy([
                'ce.id',
                'ce.nombre',
                'ce.fecha_inicio',
                'ce.fecha_fin',
                'm.nombre',
                'm.codigo'
            ])
            ->orderBy('ce.fecha_inicio', 'desc')
            ->get();

        $ciclosEscolares = [];
        foreach ($cursos as $curso) {
            $cicloId = $curso->ciclo_id;
            if (!isset($ciclosEscolares[$cicloId])) {
                $ciclosEscolares[$cicloId] = [
                    'ciclo_escolar' => $curso->ciclo_escolar,
                    'fecha_inicio' => $curso->fecha_inicio,
                    'fecha_fin' => $curso->fecha_fin,
                    'materias' => []
                ];
            }

            $ciclosEscolares[$cicloId]['materias'][] = [
                'materia' => $curso->materia,
                'clave_materia' => $curso->clave_materia,
                'calificacion_final' => $curso->calificacion_final,
                'total_evaluaciones' => $curso->total_evaluaciones
            ];
        }

        return response()->json([
            'message' => 'Kardex obtenido exitosamente',
            'data' => [
                'alumno' => $alumno,
                'ciclos_escolares' => array_values($ciclosEscolares)
            ]
        ], 200);
    }

    public function kardexPorCiclo($alumno_id, $ciclo_id)
    {
        $alumno = DB::table('users as u')
            ->select([
                'u.id as alumno_id',
                DB::raw('CONCAT(u.name, " ", u.lastname) as nombre_completo'),
                'u.matricula',
                'u.curp',
                'car.nombre as carrera',
                'cam.nombre as campus',
                'ce.nombre as ciclo_escolar',
                'ce.fecha_inicio',
                'ce.fecha_fin',
            ])
            ->leftJoin('carreras as car', 'car.id', '=', 'u.carrera_id')
            ->leftJoin('campus as cam', 'cam.id', '=', 'u.campus_id')
            ->join('inscripciones as ins', 'ins.user_id', '=', 'u.id')
            ->join('cursos as cur', 'cur.id', '=', 'ins.curso_id')
            ->join('ciclos_escolares as ce', 'ce.id', '=', 'cur.ciclo_escolar_id')
            ->where('u.id', $alumno_id)
            ->where('u.rols_id', 3) 
            ->where('ce.id', $ciclo_id)
            ->first();

        if (!$alumno) {
            return response()->json([
                'message' => 'No se encontraron datos para este alumno en el ciclo indicado o no es un alumno válido'
            ], 404);
        }

        $materias = DB::table('cursos as cur')
            ->select([
                'm.nombre as materia',
                'm.codigo as clave_materia',
                DB::raw('ROUND(AVG(cal.calificacion), 2) as calificacion_final'),
                DB::raw('COUNT(DISTINCT cal.id) as total_evaluaciones')
            ])
            ->join('materias as m', 'm.id', '=', 'cur.materia_id')
            ->join('inscripciones as ins', 'ins.curso_id', '=', 'cur.id')
            ->leftJoin('calificaciones as cal', function ($join) {
                $join->on('cal.alumno_id', '=', 'ins.user_id')
                     ->on('cal.curso_id', '=', 'cur.id');
            })
            ->where('ins.user_id', $alumno_id)
            ->where('cur.ciclo_escolar_id', $ciclo_id)
            ->groupBy(['m.nombre', 'm.codigo'])
            ->orderBy('m.nombre', 'asc')
            ->get();

        return response()->json([
            'message' => 'Kardex del ciclo obtenido correctamente',
            'data' => [
                'alumno' => $alumno,
                'materias' => $materias
            ]
        ], 200);
    }

    /**
     * Generar PDF del kardex por ciclo
     */
    public function generarKardexCicloPDF($alumno_id, $ciclo_id)
    {
        try {
            // Obtener datos del alumno y ciclo
            $alumno = DB::table('users as u')
                ->select([
                    'u.id as alumno_id',
                    DB::raw('CONCAT(u.name, " ", u.lastname) as nombre_completo'),
                    'u.matricula',
                    'u.curp',
                    'car.nombre as carrera',
                    'cam.nombre as campus',
                    'ce.nombre as ciclo_escolar',
                    'ce.fecha_inicio',
                    'ce.fecha_fin',
                ])
                ->leftJoin('carreras as car', 'car.id', '=', 'u.carrera_id')
                ->leftJoin('campus as cam', 'cam.id', '=', 'u.campus_id')
                ->join('inscripciones as ins', 'ins.user_id', '=', 'u.id')
                ->join('cursos as cur', 'cur.id', '=', 'ins.curso_id')
                ->join('ciclos_escolares as ce', 'ce.id', '=', 'cur.ciclo_escolar_id')
                ->where('u.id', $alumno_id)
                ->where('u.rols_id', 3)
                ->where('ce.id', $ciclo_id)
                ->first();

            if (!$alumno) {
                return response()->json([
                    'message' => 'No se encontraron datos para este alumno en el ciclo indicado'
                ], 404);
            }

            // Obtener materias del ciclo
            $materias = DB::table('cursos as cur')
                ->select([
                    'm.nombre as materia',
                    'm.codigo as clave_materia',
                    DB::raw('ROUND(AVG(cal.calificacion), 2) as calificacion_final'),
                    DB::raw('COUNT(DISTINCT cal.id) as total_evaluaciones')
                ])
                ->join('materias as m', 'm.id', '=', 'cur.materia_id')
                ->join('inscripciones as ins', 'ins.curso_id', '=', 'cur.id')
                ->leftJoin('calificaciones as cal', function ($join) {
                    $join->on('cal.alumno_id', '=', 'ins.user_id')
                         ->on('cal.curso_id', '=', 'cur.id');
                })
                ->where('ins.user_id', $alumno_id)
                ->where('cur.ciclo_escolar_id', $ciclo_id)
                ->groupBy(['m.nombre', 'm.codigo'])
                ->orderBy('m.nombre', 'asc')
                ->get();

            // Calcular estadísticas
            $calificaciones = $materias->pluck('calificacion_final')->filter()->toArray();
            $promedio = count($calificaciones) > 0 ? round(array_sum($calificaciones) / count($calificaciones), 2) : null;
            $aprobadas = $materias->filter(fn($m) => $m->calificacion_final >= 70)->count();
            $reprobadas = $materias->filter(fn($m) => $m->calificacion_final !== null && $m->calificacion_final < 70)->count();

            // Datos para la vista
            $data = [
                'alumno' => $alumno,
                'materias' => $materias,
                'promedio' => $promedio,
                'aprobadas' => $aprobadas,
                'reprobadas' => $reprobadas,
                'total' => $materias->count(),
                'fecha_generacion' => now()->format('d/m/Y H:i:s')
            ];

            // Generar PDF
            $pdf = PDF::loadView('pdf.kardex-ciclo', $data);
            $pdf->setPaper('letter', 'portrait');

            // Nombre del archivo
            $filename = 'kardex_' . $alumno->matricula . '_' . $ciclo_id . '.pdf';

            return $pdf->stream($filename);
            // O para descargar directamente: return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Error al generar PDF del kardex: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error al generar el PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generar PDF del kardex completo (todos los ciclos)
     */
    public function generarKardexCompletoPDF($alumno_id)
    {
        try {
            // Obtener datos del alumno
            $alumno = DB::table('users as u')
                ->select([
                    'u.id as alumno_id',
                    DB::raw('CONCAT(u.name, " ", u.lastname) as nombre_completo'),
                    'u.matricula',
                    'car.nombre as carrera',
                    'cam.nombre as campus'
                ])
                ->leftJoin('carreras as car', 'car.id', '=', 'u.carrera_id')
                ->leftJoin('campus as cam', 'cam.id', '=', 'u.campus_id')
                ->where('u.id', $alumno_id)
                ->where('u.rols_id', 3)
                ->first();

            if (!$alumno) {
                return response()->json([
                    'message' => 'Alumno no encontrado o no es un alumno válido'
                ], 404);
            }

            // Obtener todos los cursos del alumno
            $cursos = DB::table('ciclos_escolares as ce')
                ->select([
                    'ce.id as ciclo_id',
                    'ce.nombre as ciclo_escolar',
                    'ce.fecha_inicio',
                    'ce.fecha_fin',
                    'm.nombre as materia',
                    'm.codigo as clave_materia',
                    DB::raw('ROUND(AVG(cal.calificacion), 2) as calificacion_final'),
                    DB::raw('COUNT(DISTINCT cal.id) as total_evaluaciones')
                ])
                ->join('cursos as cur', 'cur.ciclo_escolar_id', '=', 'ce.id')
                ->join('inscripciones as ins', 'ins.curso_id', '=', 'cur.id')
                ->join('materias as m', 'm.id', '=', 'cur.materia_id')
                ->leftJoin('calificaciones as cal', function ($join) {
                    $join->on('cal.alumno_id', '=', 'ins.user_id')
                         ->on('cal.curso_id', '=', 'cur.id');
                })
                ->where('ins.user_id', $alumno_id)
                ->groupBy([
                    'ce.id',
                    'ce.nombre',
                    'ce.fecha_inicio',
                    'ce.fecha_fin',
                    'm.nombre',
                    'm.codigo'
                ])
                ->orderBy('ce.fecha_inicio', 'desc')
                ->get();

            // Organizar por ciclos
            $ciclosEscolares = [];
            foreach ($cursos as $curso) {
                $cicloId = $curso->ciclo_id;
                if (!isset($ciclosEscolares[$cicloId])) {
                    $ciclosEscolares[$cicloId] = [
                        'ciclo_escolar' => $curso->ciclo_escolar,
                        'fecha_inicio' => $curso->fecha_inicio,
                        'fecha_fin' => $curso->fecha_fin,
                        'materias' => []
                    ];
                }

                $ciclosEscolares[$cicloId]['materias'][] = [
                    'materia' => $curso->materia,
                    'clave_materia' => $curso->clave_materia,
                    'calificacion_final' => $curso->calificacion_final,
                    'total_evaluaciones' => $curso->total_evaluaciones
                ];
            }

            $todasCalificaciones = [];
            $totalMaterias = 0;
            $aprobadas = 0;
            $reprobadas = 0;

            foreach ($ciclosEscolares as &$ciclo) {
                $calificacionesCiclo = [];
                foreach ($ciclo['materias'] as $materia) {
                    $totalMaterias++;
                    if ($materia['calificacion_final'] !== null) {
                        $todasCalificaciones[] = $materia['calificacion_final'];
                        $calificacionesCiclo[] = $materia['calificacion_final'];
                        
                        if ($materia['calificacion_final'] >= 70) {
                            $aprobadas++;
                        } else {
                            $reprobadas++;
                        }
                    }
                }
                $ciclo['promedio'] = count($calificacionesCiclo) > 0 
                    ? round(array_sum($calificacionesCiclo) / count($calificacionesCiclo), 2) 
                    : null;
            }

            $promedioGeneral = count($todasCalificaciones) > 0 
                ? round(array_sum($todasCalificaciones) / count($todasCalificaciones), 2) 
                : null;

            // Datos para la vista
            $data = [
                'alumno' => $alumno,
                'ciclos_escolares' => array_values($ciclosEscolares),
                'promedio_general' => $promedioGeneral,
                'total_materias' => $totalMaterias,
                'aprobadas' => $aprobadas,
                'reprobadas' => $reprobadas,
                'fecha_generacion' => now()->format('d/m/Y H:i:s')
            ];

            // Generar PDF
            $pdf = PDF::loadView('pdf.kardex-completo', $data);
            $pdf->setPaper('letter', 'portrait');

            // Nombre del archivo
            $filename = 'kardex_completo_' . $alumno->matricula . '.pdf';

            return $pdf->stream($filename);
            // O para descargar: return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Error al generar PDF del kardex completo: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error al generar el PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function ciclosCursados($alumno_id)
    {
        $esAlumno = DB::table('users')
            ->where('id', $alumno_id)
            ->where('rols_id', 3)
            ->exists();

        if (!$esAlumno) {
            return response()->json([
                'message' => 'El usuario no es un alumno o no existe'
            ], 404);
        }

        $ciclos = DB::table('ciclos_escolares as ce')
            ->select([
                'ce.id as ciclo_id',
                'ce.nombre as ciclo_escolar',
                'ce.fecha_inicio',
                'ce.fecha_fin'
            ])
            ->join('cursos as cur', 'cur.ciclo_escolar_id', '=', 'ce.id')
            ->join('inscripciones as ins', 'ins.curso_id', '=', 'cur.id')
            ->where('ins.user_id', $alumno_id)
            ->distinct()
            ->orderBy('ce.fecha_inicio', 'desc')
            ->get();

        if ($ciclos->isEmpty()) {
            return response()->json([
                'message' => 'No se encontraron ciclos cursados para este alumno'
            ], 404);
        }

        return response()->json([
            'message' => 'Ciclos cursados obtenidos exitosamente',
            'data' => $ciclos
        ], 200);
    }
}