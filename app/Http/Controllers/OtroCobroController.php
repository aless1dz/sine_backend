<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otro_Cobro;
use App\Models\User;
use App\Models\AlumnoDato;
use App\Models\Cobro;
use Illuminate\Support\Facades\Validator;

class OtroCobroController extends Controller
{
    public function index()
    {
        $otros = Otro_Cobro::all();
        return response()->json($otros);
    }

    public function show($id)
    {
        $otro = Otro_Cobro::find($id);
        if(!$otro) {
            return response()->json(['message' => 'Otro cobro no encontrado.'], 404);
        }
        return response()->json($otro);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'cantidad' => 'required|numeric|min:0',
            'aplicacion' => 'required|string|max:255',
            'nivel_id' => 'nullable|integer|exists:niveles,id',
            'grado_grupo' => 'nullable|string|max:255',
            'alumno_id' => 'nullable|integer|exists:users,id',
            'activo' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo guardar el otro cobro.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $otro = Otro_Cobro::create($request->all());

        return response()->json($otro);
    }

    public function update(Request $request, $id)
    {
        $otro = Otro_Cobro::find($id);
        if(!$otro) {
            return response()->json(['message' => 'Otro cobro no encontrado.'], 404);
        }
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'cantidad' => 'required|numeric|min:0',
            'aplicacion' => 'required|string|max:255',
            'nivel_id' => 'nullable|integer|exists:niveles,id',
            'grado_grupo' => 'nullable|string|max:255',
            'alumno_id' => 'nullable|integer|exists:users,id',
            'activo' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo actualizar el otro cobro.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $otro->update($request->all());

        return response()->json($otro);
    }

    public function destroy($id)
    {
        $otro = Otro_Cobro::find($id);
        if(!$otro) {
            return response()->json(['message' => 'Otro cobro no encontrado.'], 404);
        }
        $otro->delete();

        return response()->json(['message' => 'Otro cobro eliminado.']);
    }

    /**
     * Asigna un Otro Cobro a distintos alcances creando registros en cobros.
     * Alcances: alumno, alumnos, grupo (por texto grado_grupo), nivel, institucion
     */
    public function asignar(Request $request, $id)
    {
        $otro = Otro_Cobro::find($id);
        if (!$otro) {
            return response()->json(['message' => 'Otro cobro no encontrado.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'scope' => 'required|in:alumno,alumnos,grupo,nivel,institucion',
            'ciclo_escolar_id' => 'nullable|integer|exists:ciclos_escolares,id',
            'piezas' => 'required|integer|min:1',
            'alumno_id' => 'nullable|integer|exists:users,id',
            'alumnos_ids' => 'nullable|array',
            'alumnos_ids.*' => 'integer|exists:users,id',
            'nivel_id' => 'nullable|integer|exists:niveles,id',
            'grado_grupo' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Datos inválidos', 'errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $scope = $data['scope'];
        $piezas = (int) $data['piezas'];
        $cicloId = $data['ciclo_escolar_id'] ?? null;

        // Determinar alumnos destino
        $alumnos = collect();
        if ($scope === 'alumno') {
            $alumnos = User::query()->where('id', (int)$data['alumno_id'])->get();
        } elseif ($scope === 'alumnos') {
            $alumnos = User::query()->whereIn('id', $data['alumnos_ids'] ?? [])->get();
        } elseif ($scope === 'nivel') {
            $alumnos = User::query()
                ->where('rols_id', 3)
                ->whereIn('id', function ($q) use ($data) {
                    $q->select('user_id')->from('alumno_datos')->where('nivel_id', (int)$data['nivel_id']);
                })->get();
        } elseif ($scope === 'grupo') {
            // Basado en alumno_datos.grado_grupo (o grado/grupo)
            $gg = $data['grado_grupo'] ?? null;
            $alumnos = User::query()->where('rols_id', 3)
                ->whereIn('id', function ($q) use ($gg) {
                    $q->select('user_id')->from('alumno_datos')
                        ->where(function ($w) use ($gg) {
                            $w->where('grado_grupo', $gg)
                              ->orWhere('grado', $gg)
                              ->orWhere('grupo', $gg)
                              ->orWhereRaw("TRIM(CONCAT(IFNULL(grado,''),' ',IFNULL(grupo,''))) = ?", [$gg]);
                        });
                })->get();
        } elseif ($scope === 'institucion') {
            $alumnos = User::query()->where('rols_id', 3)->get();
        }

        if ($alumnos->isEmpty()) {
            return response()->json(['message' => 'No se encontraron alumnos destino para el alcance solicitado. Verifique que existan alumnos con rol estudiante y que estén vinculados al nivel/grupo si aplica.'], 422);
        }

        $created = [];
        foreach ($alumnos as $alumno) {
            $monto = (float)$otro->cantidad * $piezas;
            $cobro = Cobro::create([
                'alumno_id' => $alumno->id,
                'registration_id' => null,
                'otro_cobro_id' => $otro->id,
                'caja_id' => null,
                'mes' => null,
                'ciclo_escolar_id' => $cicloId,
                'monto_original' => $monto,
                'beca_aplicada' => 0,
                'descuento_aplicado' => 0,
                'fecha_emision' => now(),
                'total' => $monto,
                'fecha_limite_pago' => null,
                'pagado' => false,
            ]);
            $created[] = $cobro->id;
        }

        return response()->json([
            'message' => 'Cargos generados',
            'cobros_creados' => $created,
            'alumnos' => $alumnos->pluck('id')
        ]);
    }
}
