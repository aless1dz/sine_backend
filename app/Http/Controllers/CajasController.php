<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Caja;
use Illuminate\Support\Facades\Validator;

class CajasController extends Controller
{
    public function index()
    {

        $cajas = Caja::where('activa', true)
            ->with('responsable:id,name') // opcional, si quieres mostrar el responsable
            ->get();

        return response()->json(['data' => $cajas]);
    }


    public function show($id)
    {
        $caja = Caja::find($id);
        if(!$caja)
            {
                return response()->json(['message' => 'Caja no encontrada.'], 404);
            }

        return response()->json($caja);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'responsable_id' => 'nullable|exists:users,id',
            'descripcion' => 'nullable|string',
            'activa' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $caja = Caja::create($validator->validated());
        return response()->json($caja, 201);
    }
    public function update(Request $request, $id)
    {
        $caja = Caja::find($id);
        if(!$caja)
            {
                return response()->json(['message' => 'Caja no encontrada.'], 404);
            }
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'responsable_id' => 'nullable|exists:users,id',
            'descripcion' => 'nullable|string',
            'activa' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $caja->update($validator->validated());
        return response()->json($caja);
    }

    public function destroy($id)
    {
        $caja = Caja::find($id);
        if(!$caja)
            {
                return response()->json(['message' => 'Caja no encontrada.'], 404);
            }

         $caja->delete();
         return response()->json(['message' => 'Caja eliminada exitosamente.']);
    }

    public function toggleActiva(Request $request, $id)
    {
        $caja = Caja::find($id);

        if (!$caja) {
            return response()->json(['message' => 'Caja no encontrada.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'activa' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $caja->activa = $request->activa;
        $caja->save();

        return response()->json([
            'message' => 'Estado de caja actualizado exitosamente.',
            'data' => $caja->load(['cobros', 'pagos'])
        ]);
    }
    public function resumen($id)
{
    $caja = Caja::with(['cobros', 'pagos'])->find($id);

    if (!$caja) {
        return response()->json(['message' => 'Caja no encontrada.'], 404);
    }

    $totalCobros = $caja->cobros->sum('monto');
    $totalPagos = $caja->pagos->sum('monto');
    $balance = $totalCobros - $totalPagos;

    return response()->json([
        'caja' => $caja->nombre,
        'total_cobros' => $totalCobros,
        'total_pagos' => $totalPagos,
        'balance' => $balance,
        'detalle_cobros' => $caja->cobros,
        'detalle_pagos' => $caja->pagos,
    ]);
}

}
