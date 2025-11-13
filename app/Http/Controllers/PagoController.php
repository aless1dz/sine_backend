<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use Illuminate\Support\Facades\Validator;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $query = Pago::with(['cobro.alumno', 'registradoPor', 'caja', 'confirmadoPor']);

        // Filtrar por caja si se proporciona
        if ($request->has('caja_id')) {
            $query->where('caja_id', $request->caja_id);
        }

        // Filtrar por estado de confirmación
        if ($request->has('confirmado')) {
            $query->where('confirmado', $request->confirmado);
        }

        $pagos = $query->orderBy('created_at', 'desc')->get();
        return response()->json($pagos);
    }

    public function show($id)
    {
        $pago = Pago::with(['cobro.alumno', 'registradoPor', 'caja', 'confirmadoPor'])->find($id);

        if(!$pago) {
            return response()->json(['message' => 'Pago no encontrado.'], 404);
        }

        return response()->json($pago);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cobro_id' => 'required|exists:cobros,id',
            'user_id' => 'required|exists:users,id',
            'caja_id' => 'required|exists:cajas,id',
            'folio' => 'required|string|max:255|unique:pagos,folio',
            'monto_pagado' => 'required|numeric|min:0',
            'fecha_pago' => 'required|date',
            'metodo_pago' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'facturado' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pago = Pago::create(array_merge(
            $validator->validated(),
            ['confirmado' => false]
        ));

        return response()->json([
            'message' => 'Pago registrado exitosamente.',
            'data' => $pago->load(['cobro.alumno', 'registradoPor', 'caja'])
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $pago = Pago::find($id);

        if(!$pago) {
            return response()->json(['message' => 'Pago no encontrado.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'cobro_id' => 'sometimes|required|exists:cobros,id',
            'user_id' => 'sometimes|required|exists:users,id',
            'caja_id' => 'sometimes|required|exists:cajas,id',
            'folio' => 'sometimes|required|string|max:255|unique:pagos,folio,'.$id,
            'monto_pagado' => 'sometimes|required|numeric|min:0',
            'fecha_pago' => 'sometimes|required|date',
            'metodo_pago' => 'sometimes|required|string|max:255',
            'tipo' => 'sometimes|required|string|max:255',
            'facturado' => 'sometimes|required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pago->update($validator->validated());

        return response()->json([
            'message' => 'Pago actualizado exitosamente.',
            'data' => $pago->load(['cobro.alumno', 'registradoPor', 'caja'])
        ]);
    }

    public function destroy($id)
    {
        $pago = Pago::find($id);

        if(!$pago) {
            return response()->json(['message' => 'Pago no encontrado.'], 404);
        }

        $pago->delete();
        return response()->json(['message' => 'Pago eliminado exitosamente.']);
    }

    /**
     * Confirmar un pago (solo para contadora)
     */
    public function confirmar(Request $request, $id)
    {
        $pago = Pago::find($id);

        if (!$pago) {
            return response()->json(['message' => 'Pago no encontrado.'], 404);
        }

        if ($pago->confirmado) {
            return response()->json(['message' => 'El pago ya está confirmado.'], 400);
        }

        $pago->confirmado = true;
        $pago->confirmado_por = $request->user()->id;
        $pago->fecha_confirmacion = now();
        $pago->save();

        return response()->json([
            'message' => 'Pago confirmado exitosamente.',
            'data' => $pago->load(['cobro.alumno', 'registradoPor', 'caja', 'confirmadoPor'])
        ]);
    }

    /**
     * Obtener pagos pendientes de confirmación por caja
     */
    public function pendientesPorCaja($cajaId)
    {
        $pagos = Pago::with(['cobro.alumno', 'registradoPor', 'caja'])
            ->where('caja_id', $cajaId)
            ->where('confirmado', false)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Pagos pendientes de confirmación',
            'data' => $pagos
        ]);
    }
}
