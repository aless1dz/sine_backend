<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colegiatura;
use Illuminate\Support\Facades\Validator;
use App\Models\Cobro;
use App\Models\User;
use App\Models\Nivel;
use Illuminate\Support\Facades\DB;

class ColegiaturasController extends Controller
{
  public function index(Request $request)
{
    $colegiaturas = Colegiatura::with(['nivel', 'cicloEscolar'])
        ->whereHas('nivel', function ($query) {
            $query->where('campus_id', auth()->user()->campus_id);
        })
        ->paginate(10); // 👈 PAGINACIÓN

    $data = $colegiaturas->getCollection()->map(function ($colegiatura) {
        $totalAlumnos = User::whereHas('alumnoDatos', function ($q) use ($colegiatura) {
                $q->where('nivel_id', $colegiatura->nivel_id)
                  ->where('ciclo_escolar_id', $colegiatura->ciclo_escolar_id)
                  ->where('campus_id', auth()->user()->campus_id);
            })
            ->where('rols_id', 3)
            ->where('status', true)
            ->count();

        $alumnosConCargo = Cobro::where('colegiatura_id', $colegiatura->id)
            ->distinct('alumno_id')
            ->count('alumno_id');

        $colegiatura->alumnos_con_cargo = $alumnosConCargo;
        $colegiatura->alumnos_sin_cargo = $totalAlumnos - $alumnosConCargo;

        return [
            'id' => $colegiatura->id,
            'mes' => $colegiatura->mes,
            'nivel_id' => $colegiatura->nivel_id,           // ← AGREGAR
            'ciclo_escolar_id' => $colegiatura->ciclo_escolar_id, // ← AGREGAR
            'nivel' => $colegiatura->nivel?->nombre ?? 'N/A',
            'ciclo' => $colegiatura->cicloEscolar?->nombre ?? 'N/A',
            'cantidad' => $colegiatura->cantidad,
            'limite_pago' => $colegiatura->limite_pago,
            'ultimo_cargo' => $colegiatura->ultimo_cargo,
            'alumnos_sin_cargo' => $colegiatura->alumnos_sin_cargo,
            'alumnos_con_cargo' => $colegiatura->alumnos_con_cargo,
            'activo' => $colegiatura->activo,
        ];

    });

    return response()->json([
        'status' => true,
        'data' => $data,
        'pagination' => [
            'current_page' => $colegiaturas->currentPage(),
            'last_page' => $colegiaturas->lastPage(),
            'per_page' => $colegiaturas->perPage(),
            'total' => $colegiaturas->total(),
        ]
    ]);
}


public function indexTable(Request $request)
{
    $colegiaturas = Colegiatura::with(['nivel', 'cicloEscolar'])
        ->whereHas('nivel', function ($query) {
            $query->where('campus_id', auth()->user()->campus_id);
        })
        ->when($request->nivel_id, fn($q) => $q->where('nivel_id', $request->nivel_id))
        ->when($request->ciclo_escolar_id, fn($q) => $q->where('ciclo_escolar_id', $request->ciclo_escolar_id))
        ->get();

    $colegiaturas = $colegiaturas->map(function ($colegiatura) {
        $totalAlumnos = User::whereHas('alumnoDatos', function ($q) use ($colegiatura) {
            $q->where('nivel_id', $colegiatura->nivel_id)
              ->where('ciclo_escolar_id', $colegiatura->ciclo_escolar_id)
              ->where('campus_id', auth()->user()->campus_id);
        })
        ->where('rols_id', 3)
        ->where('status', true)
        ->count();

        $alumnosConCargo = Cobro::where('colegiatura_id', $colegiatura->id)
            ->distinct('alumno_id')
            ->count('alumno_id');

        $colegiatura->alumnos_con_cargo = $alumnosConCargo;
        $colegiatura->alumnos_sin_cargo = $totalAlumnos - $alumnosConCargo;

        return [
            'id' => $colegiatura->id,
            'mes' => $colegiatura->mes,
            'nivel_id' => $colegiatura->nivel_id,
            'ciclo_escolar_id' => $colegiatura->ciclo_escolar_id,
            'nivel' => $colegiatura->nivel?->nombre ?? 'N/A',
            'ciclo' => $colegiatura->cicloEscolar?->nombre ?? 'N/A',
            'cantidad' => $colegiatura->cantidad,
            'fecha_cargo' => $colegiatura->fecha_cargo,
            'limite_pago' => $colegiatura->limite_pago,
        ];
    });

    return response()->json([
        'status' => true,
        'data' => $colegiaturas,
    ]);
}





    public function show($id)
    {
        $colegiatura = Colegiatura::find($id);
        if(!$colegiatura) {
            return response()->json(['message' => 'Colegiatura no encontrada.'], 404);
        }
        return response()->json($colegiatura);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mes' => 'required|string|max:255',
            'ciclo_escolar_id' => 'required|integer|exists:ciclos_escolares,id',
            'nivel_id' => 'required|integer|exists:niveles,id',
            'cantidad' => 'required|numeric|min:0',
            'fecha_cargo' => 'nullable|date',
            'limite_pago' => 'nullable|date',
            'pagado' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo guardar la colegiatura.',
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

        $colegiatura = Colegiatura::create($data);
        return response()->json($colegiatura);

    }

    public function update(Request $request, $id)
    {
        $colegiatura = Colegiatura::whereHas('nivel', function($query) {
            $query->where('campus_id', auth()->user()->campus_id);
        })->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'mes' => 'required|string|max:255',
            'ciclo_escolar_id' => 'required|integer|exists:ciclos_escolares,id',
            'nivel_id' => 'required|integer|exists:niveles,id',
            'cantidad' => 'required|numeric|min:0',
            'fecha_cargo' => 'nullable|date',
            'limite_pago' => 'nullable|date',
            'pagado' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo actualizar la colegiatura.',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Verificar que el nuevo nivel pertenece al campus
        if ($request->has('nivel_id')) {
            $nivel = Nivel::where('id', $request->nivel_id)
                ->where('campus_id', auth()->user()->campus_id)
                ->first();

            if (!$nivel) {
                return response()->json([
                    'message' => 'El nivel no pertenece a su campus.',
                ], 422);
            }
        }

        $data = $request->all();
        $data['campus_id'] = auth()->user()->campus_id;

        $colegiatura->update($data);

        return response()->json($colegiatura);
    }

    public function destroy($id)
    {
        $colegiatura = Colegiatura::whereHas('nivel', function($query) {
            $query->where('campus_id', auth()->user()->campus_id);
        })->findOrFail($id);

        $colegiatura->delete();

        return response()->json(['message' => 'Colegiatura eliminada.']);
    }

   public function crearCargos(Request $request, $id)
{
    try {
        DB::beginTransaction();

        $colegiatura = Colegiatura::whereHas('nivel', function ($q) {
            $q->where('campus_id', auth()->user()->campus_id);
        })->findOrFail($id);

        if (!$colegiatura->activo) {
            return response()->json(['message' => 'No se pueden crear cargos para una colegiatura inactiva'], 400);
        }

        // Buscar todos los alumnos activos del mismo nivel y ciclo
        $alumnos = User::whereHas('alumnoDatos', function ($query) use ($colegiatura) {
            $query->where('nivel_id', $colegiatura->nivel_id)
                ->where('ciclo_escolar_id', $colegiatura->ciclo_escolar_id)
                ->where('campus_id', auth()->user()->campus_id);
        })
        ->where('rols_id', 3) // rol de alumno
        ->where('status', true)
        ->get();

        if ($alumnos->isEmpty()) {
            return response()->json(['message' => 'No hay alumnos disponibles para crear cargos'], 404);
        }

        $cargosCreados = 0;

        foreach ($alumnos as $alumno) {
            $cargoExistente = Cobro::where('colegiatura_id', $colegiatura->id)
                ->where('alumno_id', $alumno->id)
                ->exists();

            if (!$cargoExistente) {
                Cobro::create([
                    'alumno_id' => $alumno->id,
                    'colegiatura_id' => $colegiatura->id,
                    'monto_original' => $colegiatura->cantidad,
                    'total' => $colegiatura->cantidad,
                    'fecha_emision' => now(),
                    'fecha_limite_pago' => $colegiatura->limite_pago,
                    'pagado' => false,
                    'campus_id' => auth()->user()->campus_id,
                ]);
                $cargosCreados++;
            }
        }

        // Actualizar contadores
        $totalAlumnos = $alumnos->count();
        $colegiatura->alumnos_con_cargo = Cobro::where('colegiatura_id', $colegiatura->id)
            ->distinct('alumno_id')
            ->count('alumno_id');
        $colegiatura->alumnos_sin_cargo = $totalAlumnos - $colegiatura->alumnos_con_cargo;
        $colegiatura->ultimo_cargo = now();
        $colegiatura->save();

        DB::commit();

        return response()->json([
            'message' => "Se crearon $cargosCreados cargos exitosamente 🎉",
            'colegiatura' => $colegiatura
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'message' => 'Error al crear los cargos',
            'error' => $e->getMessage()
        ], 500);
    }
}




    public function createBatch(Request $request)
{
    $validated = $request->validate([
        'meses' => 'required|integer|min:1|max:12',
        'nivel_id' => 'required|exists:niveles,id',
        'ciclo_escolar_id' => 'required|exists:ciclos_escolares,id',
        'cantidad' => 'required|numeric|min:1',
        'fechas' => 'required|array|min:1',
        'fechas.*.fecha_cargo' => 'required|date',
        'fechas.*.limite_pago' => 'required|date|after_or_equal:fechas.*.fecha_cargo',
    ]);

    $user = $request->user();
    $campusId = $user->campus_id;

    $colegiaturas = [];

    for ($i = 0; $i < $validated['meses']; $i++) {
        $fechaCargo = $validated['fechas'][$i]['fecha_cargo'];
        $limitePago = $validated['fechas'][$i]['limite_pago'];
        $mesNombre = \Carbon\Carbon::parse($fechaCargo)->locale('es')->translatedFormat('F');

        $colegiaturas[] = [
            'mes' => ucfirst($mesNombre),
            'nivel_id' => $validated['nivel_id'],
            'ciclo_escolar_id' => $validated['ciclo_escolar_id'],
            'cantidad' => $validated['cantidad'],
            'fecha_cargo' => $fechaCargo,
            'limite_pago' => $limitePago,
            'campus_id' => $campusId,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    \App\Models\Colegiatura::insert($colegiaturas);

    return response()->json([
        'message' => 'Colegaturas creadas correctamente 🎉',
        'data' => $colegiaturas
    ]);
}


public function toggle(Request $request, $id)
{
    $colegiatura = Colegiatura::findOrFail($id);

    $colegiatura->activo = !$colegiatura->activo;
    $colegiatura->save();

    return response()->json([
        'message' => 'Colegiatura activada/desactivada correctamente 🎉',
        'data' => $colegiatura
    ]);
}

public function getStudentsByNivelYCiclo(Request $request)
{
    $nivelId = $request->query('nivel_id');
    $cicloId = $request->query('ciclo_id');

    $students = \App\Models\User::whereHas('alumnoDatos', function ($query) use ($nivelId, $cicloId) {
            $query->where('nivel_id', $nivelId)
                  ->where('ciclo_escolar_id', $cicloId)
                  ->where('campus_id', auth()->user()->campus_id);
        })
        ->where('rols_id', 3)
        ->where('status', true)
        ->with('alumnoDatos')
        ->get();

    return response()->json([
        'total' => $students->count(),
        'students' => $students->map(function ($student) {
            return [
                'id' => $student->id,
                'name' => $student->name . ' ' . $student->lastname,
                'matricula' => $student->matricula,
                'alumno_datos' => [
                    'grado_grupo' => $student->alumnoDatos->grado_grupo ?? '',
                ],
            ];
        }),
    ]);
}

}
