<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CargoController extends Controller
{
    public function index(Request $request)
    {
        $query = Cargo::with(['alumno', 'inscripcion', 'colegiatura', 'otroCobro']);

        // Filtros
        if ($request->has('tipo')) {
            $query->where('tipo', $request->tipo);
        }
        if ($request->has('alumno_id')) {
            $query->where('alumno_id', $request->alumno_id);
        }
        if ($request->has('pagado')) {
            $query->where('pagado', $request->boolean('pagado'));
        }

        $cargos = $query->get();

        return response()->json($cargos);
    }

    public function show($id)
    {
        $cargo = Cargo::with(['alumno', 'inscripcion', 'colegiatura', 'otroCobro'])
            ->findOrFail($id);
        return response()->json($cargo);
    }

    public function aplicarDescuento(Request $request, $id)
    {
        $cargo = Cargo::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'descuento' => 'required|numeric|min:0|max:'.$cargo->cantidad
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Descuento inválido'], 422);
        }

        $cargo->descuento = $request->descuento;
        $cargo->total = $cargo->cantidad - $cargo->descuento;
        $cargo->save();

        return response()->json($cargo);
    }

    public function marcarComoPagado($id)
    {
        $cargo = Cargo::findOrFail($id);
        $cargo->pagado = true;
        $cargo->save();

        return response()->json($cargo);
    }

    public function deshacerEntrega(Request $request, $id)
    {
        $cargo = Cargo::findOrFail($id);

        if ($cargo->pagado) {
            return response()->json(['message' => 'No se puede deshacer una entrega de un cargo pagado'], 400);
        }

        $cargo->pagado = false;
        $cargo->save();

        return response()->json($cargo);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alumno_id' => 'required|exists:users,id',
            'tipo' => 'required|in:inscripcion,colegiatura,otro',
            'cantidad' => 'required|numeric|min:0',
            'fecha_cargo' => 'required|date',
            'fecha_limite_pago' => 'nullable|date|after_or_equal:fecha_cargo',
            'registration_id' => 'required_if:tipo,inscripcion|exists:registrations,id',
            'colegiatura_id' => 'required_if:tipo,colegiatura|exists:colegiaturas,id',
            'otro_cobro_id' => 'required_if:tipo,otro|exists:otro_cobros,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $cargo = Cargo::create($request->all());
        return response()->json($cargo, 201);
    }

    public function update(Request $request, $id)
    {
        $cargo = Cargo::findOrFail($id);

        if ($cargo->pagado) {
            return response()->json(['message' => 'No se puede modificar un cargo pagado'], 400);
        }

        $validator = Validator::make($request->all(), [
            'cantidad' => 'numeric|min:0',
            'fecha_limite_pago' => 'nullable|date|after_or_equal:fecha_cargo'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $cargo->update($request->all());
        return response()->json($cargo);
    }
}
