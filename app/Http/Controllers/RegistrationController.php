<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use Illuminate\Support\Facades\Validator;
use App\Models\Cobro;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Nivel;

class RegistrationController extends Controller
{
public function index()
{
    $registrations = Registration::with(['nivel', 'cicloEscolar'])
        ->whereHas('nivel', function($query) {
            $query->where('campus_id', auth()->user()->campus_id);
        })
        ->get();

    return response()->json($registrations->map(function($registration) {
        return [
            'id' => $registration->id,
            'nombre' => $registration->nombre,
            'nivel_id' => $registration->nivel_id,
            'ciclo_id' => $registration->ciclo_id,
            'nivel' => $registration->nivel?->nombre ?? 'Nivel no encontrado',
            'ciclo' => $registration->cicloEscolar?->nombre ?? 'Ciclo no encontrado',
            'cantidad' => $registration->cantidad,
            'limite_pago' => $registration->limite_pago ? $registration->limite_pago->format('Y-m-d') : null,
            'ultimo_cargo' => $registration->ultimo_cargo ? $registration->ultimo_cargo->format('Y-m-d') : null,
            'alumnos_sin_cargo' => $registration->alumnos_sin_cargo,
            'alumnos_con_cargo' => $registration->alumnos_con_cargo,
        ];
    }));
}


public function crearCargos(Request $request, $id)
{
    try {
        DB::beginTransaction();

        $registration = Registration::whereHas('nivel', function($query) {
            $query->where('campus_id', auth()->user()->campus_id);
        })->findOrFail($id);

        // Verify if registration is active
        if (!$registration->activo) {
            return response()->json(['message' => 'No se pueden crear cargos para una inscripción inactiva'], 400);
        }

        $alumnos = User::whereHas('alumnoDatos', function($query) use ($registration) {
            $query->where('nivel_id', $registration->nivel_id)
                  ->where('ciclo_escolar_id', $registration->ciclo_id)
                  ->where('campus_id', auth()->user()->campus_id);
        })
        ->where('rols_id', 3)
        ->where('status', true)
        ->get();

        if ($alumnos->isEmpty()) {
            return response()->json(['message' => 'No hay alumnos disponibles para crear cargos'], 404);
        }

        $cargosCreados = 0;
        $errores = [];

        foreach ($alumnos as $alumno) {
            try {
                $cargoExistente = Cobro::where('registration_id', $registration->id)
                    ->where('alumno_id', $alumno->id)
                    ->exists();

                if (!$cargoExistente) {
                    Cobro::create([
                        'alumno_id' => $alumno->id,
                        'registration_id' => $registration->id,
                        'monto_original' => $registration->cantidad,
                        'total' => $registration->cantidad,
                        'fecha_emision' => now(),
                        'fecha_limite_pago' => $registration->limite_pago,
                        'pagado' => false,
                        'campus_id' => $registration->campus_id,
                    ]);
                    $cargosCreados++;
                }
            } catch (\Exception $e) {
                $errores[] = "Error al crear cargo para alumno {$alumno->id}: {$e->getMessage()}";
            }
        }

        // Update registration counters
        $totalAlumnos = $alumnos->count();
        $registration->alumnos_con_cargo = Cobro::where('registration_id', $registration->id)->distinct('alumno_id')->count('alumno_id');
        $registration->alumnos_sin_cargo = $totalAlumnos - $registration->alumnos_con_cargo;
        $registration->ultimo_cargo = now();
        $registration->save();

        DB::commit();

        return response()->json([
            'message' => "Se crearon $cargosCreados cargos exitosamente",
            'registration' => $registration,
            'errores' => $errores
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'message' => 'Error al crear los cargos',
            'error' => $e->getMessage()
        ], 500);
    }
}
// Add a method to get students count for initial registration setup
public function getStudentsCount(Request $request)
{
    $nivelId = $request->query('nivel_id');
    $cicloId = $request->query('ciclo_id');

    $count = User::whereHas('alumnoDatos', function($query) use ($nivelId, $cicloId) {
        $query->where('nivel_id', $nivelId)
              ->where('ciclo_escolar_id', $cicloId);
    })
    ->where('rols_id', 3)
    ->where('status', true)
    ->count();

    return response()->json([
        'total' => $count
    ]);
}

    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'nombre' => 'required|string|max:255',
        'nivel_id' => 'required|integer|exists:niveles,id',
        'ciclo_id' => 'required|integer|exists:ciclos_escolares,id',
        'cantidad' => 'required|numeric|min:0',
        'limite_pago' => 'nullable|date',
        'activo' => 'required|boolean',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'No se pudo guardar la inscripcion.',
            'errors' => $validator->errors(),
        ], 422);
    }

    // Verificar que el nivel pertenezca al campus
    $nivel = Nivel::where('id', $request->nivel_id)
        ->where('campus_id', auth()->user()->campus_id)
        ->first();

    if (!$nivel) {
        return response()->json([
            'message' => 'El nivel no pertenece a su campus.',
        ], 422);
    }

    // Count students before creating registration
    $totalAlumnos = User::whereHas('alumnoDatos', function($query) use ($request) {
        $query->where('nivel_id', $request->nivel_id)
              ->where('ciclo_escolar_id', $request->ciclo_id)
              ->where('campus_id', auth()->user()->campus_id);
    })
    ->where('rols_id', 3)
    ->where('status', true)
    ->count();

    $data = $request->all();
    $data['campus_id'] = auth()->user()->campus_id;
    $data['alumnos_sin_cargo'] = $totalAlumnos;
    $data['alumnos_con_cargo'] = 0;

    $registration = Registration::create($data);

    return response()->json($registration);
}

    public function update(Request $request, $id)
    {
        $registration = Registration::whereHas('nivel', function($query) {
            $query->where('campus_id', auth()->user()->campus_id);
        })->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'nivel_id' => 'required|integer|exists:niveles,id',
            'ciclo_id' => 'required|integer|exists:ciclos_escolares,id',
            'cantidad' => 'required|numeric|min:0',
            'limite_pago' => 'nullable|date',
            'activo' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo actualizar la inscripcion.',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Verificar que el nivel pertenezca al campus
        $nivel = Nivel::where('id', $request->nivel_id)
            ->where('campus_id', auth()->user()->campus_id)
            ->first();

        if (!$nivel) {
            return response()->json([
                'message' => 'El nivel no pertenece a su campus.',
            ], 422);
        }

        $data = $request->all();
        $data['campus_id'] = auth()->user()->campus_id;

        $registration->update($data);

        return response()->json($registration);
    }

    public function destroy($id)
    {
        $registration = Registration::whereHas('nivel', function($query) {
            $query->where('campus_id', auth()->user()->campus_id);
        })->findOrFail($id);

        $registration->delete();

        return response()->json(['message' => 'Registration eliminado.']);
    }

    public function getStudentDetails(Request $request)
{
    $nivelId = $request->query('nivel_id');
    $cicloId = $request->query('ciclo_id');

    $students = User::whereHas('alumnoDatos', function($query) use ($nivelId, $cicloId) {
        $query->where('nivel_id', $nivelId)
              ->where('ciclo_escolar_id', $cicloId);
    })
    ->where('rols_id', 3)
    ->where('status', true)
    ->with('alumnoDatos')
    ->get();

    return response()->json([
        'total' => $students->count(),
        'students' => $students->map(function($student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'matricula' => $student->matricula,
                'nivel_id' => $student->alumnoDatos->nivel_id,
                'ciclo_escolar_id' => $student->alumnoDatos->ciclo_escolar_id
            ];
        })
    ]);
}

public function debugStudents(Request $request)
{
    $nivelId = $request->query('nivel_id');
    $cicloId = $request->query('ciclo_id');

    $query = User::query()
        ->whereHas('alumnoDatos', function($query) use ($nivelId, $cicloId) {
            $query->where('nivel_id', $nivelId)
                  ->where('ciclo_escolar_id', $cicloId);
        })
        ->where('rols_id', 3)
        ->where('status', true);

    $sqlQuery = $query->toSql();
    $bindings = $query->getBindings();

    $students = $query->get();

    return response()->json([
        'sql' => $sqlQuery,
        'bindings' => $bindings,
        'total' => $students->count(),
        'students' => $students->map(function($student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'matricula' => $student->matricula,
                'alumno_datos' => $student->alumnoDatos
            ];
        })
    ]);
}

public function getRegistrationStudents($id)
{
    $registration = Registration::findOrFail($id);

    $students = User::whereHas('alumnoDatos', function($query) use ($registration) {
        $query->where('nivel_id', $registration->nivel_id)
              ->where('ciclo_escolar_id', $registration->ciclo_id);
    })
    ->where('rols_id', 3)
    ->where('status', true)
    ->get();

    return response()->json([
        'registration' => $registration,
        'total_students' => $students->count(),
        'students' => $students
    ]);
}

public function reporteConceptos()
{
    $conceptos = Registration::with(['nivel', 'cicloEscolar'])
        ->whereHas('nivel', fn($q) => $q->where('campus_id', auth()->user()->campus_id))
        ->get()
        ->map(fn($r) => [
            'nombre' => $r->nombre,
            'nivel' => $r->nivel?->nombre ?? 'N/A',
            'ciclo' => $r->cicloEscolar?->nombre ?? 'N/A',
            'cantidad' => $r->cantidad,
            'limite_pago' => $r->limite_pago ? $r->limite_pago->format('Y-m-d') : null,
            'activo' => $r->activo ? 'Activo' : 'Inactivo',
        ]);

    return response()->json($conceptos);
}


public function reporteTotalesPorPago()
{
    $data = Cobro::select(
        'niveles.nombre as nivel',
        'ciclos_escolares.nombre as ciclo',
        DB::raw('SUM(CASE WHEN cobros.pagado = 1 THEN 1 ELSE 0 END) as pagadas'),
        DB::raw('SUM(CASE WHEN cobros.pagado = 0 THEN 1 ELSE 0 END) as no_pagadas'),
        DB::raw('COUNT(*) as total')
    )
    ->join('registrations', 'cobros.registration_id', '=', 'registrations.id')
    ->join('niveles', 'registrations.nivel_id', '=', 'niveles.id')
    ->join('ciclos_escolares', 'registrations.ciclo_id', '=', 'ciclos_escolares.id')
    ->where('niveles.campus_id', auth()->user()->campus_id)
    ->whereNotNull('cobros.registration_id')
    ->groupBy('niveles.nombre', 'ciclos_escolares.nombre')
    ->get();

    return response()->json($data);
}

public function reporteDetallePorPago(Request $request)
{
    $estado = $request->query('estado'); // "pagado" o "no_pagado"

    $pagado = $estado === 'pagado';

    $detalles = Cobro::with(['alumno', 'registration.nivel', 'registration.cicloEscolar'])
        ->whereNotNull('registration_id')
        ->where('pagado', $pagado)
        ->whereHas('registration.nivel', fn($q) => $q->where('campus_id', auth()->user()->campus_id))
        ->get()
        ->map(fn($c) => [
            'alumno' => $c->alumno?->name ?? 'Desconocido',
            'matricula' => $c->alumno?->matricula ?? '-',
            'nivel' => $c->registration?->nivel?->nombre ?? '-',
            'ciclo' => $c->registration?->cicloEscolar?->nombre ?? '-',
            'concepto' => $c->registration?->nombre ?? '-',
            'monto' => $c->total,
            'fecha_cargo' => $c->fecha_emision?->format('Y-m-d') ?? '-',
            'fecha_limite' => $c->fecha_limite_pago?->format('Y-m-d') ?? '-',
            'estado_pago' => $c->pagado ? 'Pagado' : 'No pagado',
        ]);

    return response()->json($detalles);
}

}
