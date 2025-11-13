<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salida;
use App\Models\CorteCaja;
use Illuminate\Support\Facades\Validator;

class SalidaController extends Controller
{
    /**
     * Listar salidas
     */
    public function index(Request $request)
    {
        $query = Salida::with(['corteCaja', 'tipoPago', 'entrega', 'recibe']);

        if ($request->has('corte_caja_id')) {
            $query->where('corte_caja_id', $request->corte_caja_id);
        }

        if ($request->has('fecha')) {
            $query->where('fecha', $request->fecha);
        }

        $salidas = $query->orderBy('created_at', 'desc')->paginate(50);
        return response()->json($salidas);
    }

    /**
     * Mostrar una salida
     */
    public function show($id)
    {
        $salida = Salida::with(['corteCaja', 'tipoPago', 'entrega', 'recibe'])->find($id);

        if (!$salida) {
            return response()->json(['message' => 'Salida no encontrada.'], 404);
        }

        return response()->json($salida);
    }

    /**
     * Crear una nueva salida
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'corte_caja_id' => 'required|exists:cortes_caja,id',
            'nombre_recibe' => 'required|string|max:255',
            'concepto' => 'required|string|max:255',
            'cantidad' => 'required|numeric|min:0',
            'tipo_pago_id' => 'nullable|exists:tipos_pago,id',
            'observacion' => 'nullable|string',
            'fecha' => 'required|date',
            'hora' => 'required',
            'entrega_id' => 'nullable|exists:users,id',
            'recibe_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verificar que el corte esté abierto
        $corte = CorteCaja::find($request->corte_caja_id);
        if ($corte->estado !== 'abierto') {
            return response()->json([
                'message' => 'Solo se pueden agregar salidas a cortes de caja abiertos.'
            ], 400);
        }

        $salida = Salida::create(array_merge(
            $validator->validated(),
            [
                'entrega_id' => $request->entrega_id ?? $request->user()->id,
                'campus_id' => $request->user()->campus_id,
            ]
        ));

        return response()->json([
            'message' => 'Salida registrada exitosamente.',
            'data' => $salida->load(['corteCaja', 'tipoPago', 'entrega', 'recibe'])
        ], 201);
    }

    /**
     * Actualizar una salida
     */
    public function update(Request $request, $id)
    {
        $salida = Salida::find($id);

        if (!$salida) {
            return response()->json(['message' => 'Salida no encontrada.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre_recibe' => 'sometimes|required|string|max:255',
            'concepto' => 'sometimes|required|string|max:255',
            'cantidad' => 'sometimes|required|numeric|min:0',
            'tipo_pago_id' => 'sometimes|nullable|exists:tipos_pago,id',
            'observacion' => 'sometimes|nullable|string',
            'fecha' => 'sometimes|required|date',
            'hora' => 'sometimes|required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $salida->update($validator->validated());

        return response()->json([
            'message' => 'Salida actualizada exitosamente.',
            'data' => $salida->load(['corteCaja', 'tipoPago', 'entrega', 'recibe'])
        ]);
    }

    /**
     * Eliminar una salida
     */
    public function destroy($id)
    {
        $salida = Salida::find($id);

        if (!$salida) {
            return response()->json(['message' => 'Salida no encontrada.'], 404);
        }

        $salida->delete();

        return response()->json(['message' => 'Salida eliminada exitosamente.']);
    }
}
