<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recibo;
use App\Models\User;
use App\Models\Caja;
use App\Models\CorteCaja;
use App\Models\Cobro;
use App\Models\Otro_Cobro;
use App\Models\Cargo;
use App\Models\Beca;
use App\Models\AlumnoDato;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ReciboController extends Controller
{
    /**
     * Buscar recibos con filtros
     */
    public function index(Request $request)
    {
        $query = Recibo::with([
            'alumno',
            'caja',
            'usuario',
            'tipoPago',
            'banco',
            'recibosColegiaturas.colegiatura',
            'recibosOtrosCobros.otroCobro',
            'recibosInscripciones.inscripcion',
            'recibosBonificaciones.bonificacion'
        ]);

        // Filtros
        if ($request->has('numero_recibo')) {
            $query->where('numero_recibo', 'like', '%' . $request->numero_recibo . '%');
        }

        if ($request->has('alumno_id')) {
            $query->where('alumno_id', $request->alumno_id);
        }

        if ($request->has('fecha_pago_inicio')) {
            $query->where('fecha_pago', '>=', $request->fecha_pago_inicio);
        }

        if ($request->has('fecha_pago_fin')) {
            $query->where('fecha_pago', '<=', $request->fecha_pago_fin);
        }

        if ($request->has('fecha_emision_inicio')) {
            $query->where('fecha_emision', '>=', $request->fecha_emision_inicio);
        }

        if ($request->has('fecha_emision_fin')) {
            $query->where('fecha_emision', '<=', $request->fecha_emision_fin);
        }

        if ($request->has('usuario_cobro_id')) {
            $query->where('user_id', $request->usuario_cobro_id);
        }

        if ($request->has('tipo_pago_id')) {
            $query->where('tipo_pago_id', $request->tipo_pago_id);
        }

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('caja_id')) {
            $query->where('caja_id', $request->caja_id);
        }

        if ($request->has('especial')) {
            $query->where('especial', $request->especial);
        }

        $recibos = $query->orderBy('created_at', 'desc')->paginate(50);
        return response()->json($recibos);
    }

    /**
     * Obtener recibos del usuario actual
     */
    public function misRecibos(Request $request)
    {
        $query = Recibo::with([
            'alumno',
            'caja',
            'tipoPago'
        ])->where('user_id', $request->user()->id);

        if ($request->has('fecha_pago_inicio')) {
            $query->where('fecha_pago', '>=', $request->fecha_pago_inicio);
        }

        if ($request->has('fecha_pago_fin')) {
            $query->where('fecha_pago', '<=', $request->fecha_pago_fin);
        }

        $recibos = $query->orderBy('created_at', 'desc')->get();
        return response()->json($recibos);
    }

    /**
     * Mostrar un recibo específico
     */
    public function show($id)
    {
        $recibo = Recibo::with([
            'alumno.alumnoDatos.nivel',
            'caja',
            'usuario',
            'tipoPago',
            'banco',
            'recibosColegiaturas.colegiatura',
            'recibosOtrosCobros.otroCobro',
            'recibosInscripciones.inscripcion',
            'recibosBonificaciones.bonificacion'
        ])->find($id);

        if (!$recibo) {
            return response()->json(['message' => 'Recibo no encontrado.'], 404);
        }

        return response()->json($recibo);
    }

    /**
     * Crear un nuevo recibo
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alumno_id' => 'required|exists:users,id',
            'caja_id' => 'required|exists:cajas,id',
            'monto_total' => 'required|numeric|min:0',
            'fecha_pago' => 'required|date',
            'fecha_emision' => 'required|date',
            'tipo_pago_id' => 'nullable|exists:tipos_pago,id',
            'facturado' => 'boolean',
            'folio_cajas' => 'nullable|string',
            'comentario' => 'nullable|string',
            'folio_respaldo' => 'nullable|string',
            'fecha_folio_respaldo' => 'nullable|date',
            'banco_id' => 'nullable|exists:bancos,id',
            'especial' => 'boolean',
            'colegiaturas' => 'nullable|array',
            'otros_cobros' => 'nullable|array',
            'inscripciones' => 'nullable|array',
            'bonificaciones' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            // Obtener corte de caja abierto para esta caja
            $corteAbierto = CorteCaja::where('caja_id', $request->caja_id)
                ->where('estado', 'abierto')
                ->first();

            if (!$corteAbierto) {
                return response()->json([
                    'message' => 'No hay un corte de caja abierto para esta caja. Debe abrir un corte primero.'
                ], 400);
            }

            // Generar número de recibo
            $numeroRecibo = $this->generarNumeroRecibo($request->caja_id);

            $recibo = Recibo::create([
                'numero_recibo' => $numeroRecibo,
                'alumno_id' => $request->alumno_id,
                'caja_id' => $request->caja_id,
                'corte_caja_id' => $corteAbierto->id,
                'user_id' => $request->user()->id,
                'monto_total' => $request->monto_total,
                'fecha_pago' => $request->fecha_pago,
                'fecha_emision' => $request->fecha_emision,
                'tipo_pago_id' => $request->tipo_pago_id,
                'facturado' => $request->facturado ?? false,
                'estado' => 'activo',
                'folio_cajas' => $request->folio_cajas,
                'comentario' => $request->comentario,
                'folio_respaldo' => $request->folio_respaldo,
                'fecha_folio_respaldo' => $request->fecha_folio_respaldo,
                'banco_id' => $request->banco_id,
                'especial' => $request->especial ?? false,
                'campus_id' => $request->user()->campus_id,
            ]);

            // Crear colegiaturas del recibo
            if ($request->has('colegiaturas')) {
                foreach ($request->colegiaturas as $colegiatura) {
                    $recibo->recibosColegiaturas()->create([
                        'colegiatura_id' => $colegiatura['colegiatura_id'],
                        'fecha_limite_pago' => $colegiatura['fecha_limite_pago'] ?? null,
                        'cantidad' => $colegiatura['cantidad'],
                    ]);
                }
            }

            // Crear otros cobros del recibo
            if ($request->has('otros_cobros')) {
                foreach ($request->otros_cobros as $otroCobro) {
                    $recibo->recibosOtrosCobros()->create([
                        'otro_cobro_id' => $otroCobro['otro_cobro_id'] ?? null,
                        'pieza_concepto' => $otroCobro['pieza_concepto'] ?? null,
                        'cantidad' => $otroCobro['cantidad'],
                    ]);
                }
            }

            // Crear inscripciones del recibo
            if ($request->has('inscripciones')) {
                foreach ($request->inscripciones as $inscripcion) {
                    $recibo->recibosInscripciones()->create([
                        'registration_id' => $inscripcion['registration_id'],
                        'fecha_limite_pago' => $inscripcion['fecha_limite_pago'] ?? null,
                        'cantidad' => $inscripcion['cantidad'],
                    ]);
                }
            }

            // Crear bonificaciones del recibo
            if ($request->has('bonificaciones')) {
                foreach ($request->bonificaciones as $bonificacion) {
                    $recibo->recibosBonificaciones()->create([
                        'bonificacion_id' => $bonificacion['bonificacion_id'] ?? null,
                        'tipo' => $bonificacion['tipo'] ?? null,
                        'cantidad' => $bonificacion['cantidad'],
                    ]);
                }
            }

            // Marcar cobros como pagados
            if ($request->has('colegiaturas')) {
                $cobroIds = array_column($request->colegiaturas, 'colegiatura_id');
                Cobro::whereIn('id', $cobroIds)->update(['pagado' => true]);
            }

            if ($request->has('inscripciones')) {
                $cobroIds = array_column($request->inscripciones, 'registration_id');
                Cobro::whereIn('id', $cobroIds)->update(['pagado' => true]);
            }

            DB::commit();
            return response()->json([
                'message' => 'Recibo creado exitosamente.',
                'data' => $recibo->load([
                    'alumno',
                    'caja',
                    'tipoPago',
                    'recibosColegiaturas',
                    'recibosOtrosCobros',
                    'recibosInscripciones',
                    'recibosBonificaciones'
                ])
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al crear el recibo: ' . $e->getMessage()], 500);
        }
    }

    public function infoCaja($cajaId)
    {
        $caja = Caja::find($cajaId);
        if (!$caja) {
            return response()->json(['message' => 'Caja no encontrada.'], 404);
        }

         $ultimoRecibo = Recibo::where('caja_id', $cajaId)
        ->selectRaw('CAST(numero_recibo AS UNSIGNED) as numero')
        ->orderByDesc('numero')
        ->first();

        $nuevoNumero = $ultimoRecibo ? $ultimoRecibo->numero + 1 : 1;

         return response()->json([
        'numero_recibo' => str_pad($nuevoNumero, 5, '0', STR_PAD_LEFT),
        'folio_cajas' => $caja->folio_actual ?? 'N/A'
    ]);
    }

    /**
     * Generar número de recibo único
     */
    private function generarNumeroRecibo($cajaId)
{
    $ultimoRecibo = Recibo::where('caja_id', $cajaId)
        ->selectRaw('CAST(numero_recibo AS UNSIGNED) as numero')
        ->orderByDesc('numero')
        ->first();

    if ($ultimoRecibo && $ultimoRecibo->numero) {
        $nuevoNumero = $ultimoRecibo->numero + 1;
    } else {
        $nuevoNumero = 1;
    }

    return str_pad($nuevoNumero, 5, '0', STR_PAD_LEFT);
}


    /**
     * Cancelar un recibo
     */
    public function cancelar(Request $request, $id)
    {
        $recibo = Recibo::find($id);

        if (!$recibo) {
            return response()->json(['message' => 'Recibo no encontrado.'], 404);
        }

        if ($recibo->estado === 'cancelado') {
            return response()->json(['message' => 'El recibo ya está cancelado.'], 400);
        }

        $recibo->estado = 'cancelado';
        $recibo->save();

        return response()->json([
            'message' => 'Recibo cancelado exitosamente.',
            'data' => $recibo
        ]);
    }

    /**
     * Cancelar un recibo por número de recibo
     */
    public function cancelarPorNumero(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'numero_recibo' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $recibo = Recibo::where('numero_recibo', $request->numero_recibo)->first();

        if (!$recibo) {
            return response()->json(['message' => 'Recibo no encontrado.'], 404);
        }

        if ($recibo->estado === 'cancelado') {
            return response()->json(['message' => 'El recibo ya está cancelado.'], 400);
        }

        $recibo->estado = 'cancelado';
        $recibo->save();

        return response()->json([
            'message' => 'Recibo cancelado exitosamente.',
            'data' => $recibo->load([
                'alumno',
                'caja',
                'tipoPago'
            ])
        ]);
    }

    /**
     * Actualizar un recibo
     */
    public function update(Request $request, $id)
    {
        $recibo = Recibo::find($id);

        if (!$recibo) {
            return response()->json(['message' => 'Recibo no encontrado.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'monto_total' => 'sometimes|required|numeric|min:0',
            'fecha_pago' => 'sometimes|required|date',
            'fecha_emision' => 'sometimes|required|date',
            'tipo_pago_id' => 'sometimes|nullable|exists:tipos_pago,id',
            'facturado' => 'sometimes|boolean',
            'folio_cajas' => 'sometimes|nullable|string',
            'comentario' => 'sometimes|nullable|string',
            'folio_respaldo' => 'sometimes|nullable|string',
            'fecha_folio_respaldo' => 'sometimes|nullable|date',
            'banco_id' => 'sometimes|nullable|exists:bancos,id',
            'estado' => 'sometimes|string|in:activo,cancelado,en espera de facturación',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $recibo->update($validator->validated());

        return response()->json([
            'message' => 'Recibo actualizado exitosamente.',
            'data' => $recibo->load([
                'alumno',
                'caja',
                'tipoPago',
                'recibosColegiaturas',
                'recibosOtrosCobros',
                'recibosInscripciones',
                'recibosBonificaciones'
            ])
        ]);
    }

    /**
     * Obtener datos del alumno para punto de cobro
     */
   /**
 * Obtener datos del alumno para punto de cobro
 */
public function datosAlumno($alumnoId)
{
    $alumno = User::with('alumnoDatos.nivel', 'alumnoDatos.cicloEscolar')
        ->find($alumnoId);

    if (!$alumno) {
        return response()->json(['message' => 'Alumno no encontrado'], 404);
    }

    // Obtener cobros con todas las relaciones cargadas
    $cobros = Cobro::where('alumno_id', $alumnoId)
        ->where('pagado', false)
        ->with(['colegiatura', 'registration', 'otroCobro', 'campus'])
        ->get()
        ->map(function ($cobro) {
            // Determinar el monto correcto según el tipo de cobro
            $monto = 0;
            $descripcion = 'Cobro pendiente';

            // Debug: ver qué tiene el cobro
            Log::info('Procesando cobro', [
                'id' => $cobro->id,
                'tipo' => $cobro->tipo,
                'monto_directo' => $cobro->monto,
                'tiene_colegiatura' => !is_null($cobro->colegiatura),
                'tiene_registration' => !is_null($cobro->registration),
                'tiene_otroCobro' => !is_null($cobro->otroCobro),
            ]);

            // Prioridad 1: Usar el monto directo del cobro si existe
            if ($cobro->monto && $cobro->monto > 0) {
                $monto = $cobro->monto;
            }

            // Intentar obtener descripción y monto de las relaciones
            if ($cobro->colegiatura) {
                if ($monto == 0) {
                    $monto = $cobro->colegiatura->total ?? $cobro->colegiatura->monto_original ?? 0;
                }
                $descripcion = 'Colegiatura - ' . ($cobro->colegiatura->mes ?? 'Sin mes');
            } elseif ($cobro->registration) {
                if ($monto == 0) {
                    $monto = $cobro->registration->monto ?? $cobro->registration->cantidad ?? 0;
                }
                $descripcion = 'Inscripción - ' . ($cobro->registration->descripcion ?? 'Sin descripción');
            } elseif ($cobro->otroCobro) {
                if ($monto == 0) {
                    $monto = $cobro->otroCobro->cantidad ?? $cobro->otroCobro->monto ?? 0;
                }
                $descripcion = $cobro->otroCobro->concepto ?? $cobro->otroCobro->nombre ?? 'Otro cobro';
            }



            $resultado = [
                'id' => $cobro->id,
                'tipo' => $cobro->tipo,
                'descripcion' => $descripcion,
                'monto' => (float) $monto, // Asegurar que sea número
                'fecha_limite' => $cobro->fecha_limite_pago ?? null,
                'pagado' => (bool) $cobro->pagado,
            ];

            // Agregar IDs específicos según el tipo de cobro
            if ($cobro->colegiatura_id) {
                $resultado['colegiatura_id'] = $cobro->colegiatura_id;
            }
            if ($cobro->registration_id) {
                $resultado['registration_id'] = $cobro->registration_id;
            }
            if ($cobro->otro_cobro_id) {
                $resultado['otro_cobro_id'] = $cobro->otro_cobro_id;
            }

            return $resultado;
        });

    return response()->json([
        'alumno' => $alumno,
        'cobros_pendientes' => $cobros,
    ]);
}
}
