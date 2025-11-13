<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cobro;
use Illuminate\Support\Facades\Validator;


class CobroController extends Controller
{
    public function index()
    {
        $cobros = Cobro::all();
        return response()->json($cobros);
    }

    public function show($id)
    {
        $cobro = Cobro::find($id);
        if(!$cobro)
            {
                return response()->json(['message' => 'Cobro no encontrada.'], 404);
            }

        return response()->json($cobro);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alumno_id' => 'required|exists:users,id',
            'perfil_cobro_id' => 'required|exists:perfiles_cobro,id',
            'mes' => 'required|string|max:255',
            'ciclo_escolar' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'fecha_limite_pago' => 'nullable|date',
            'pagado' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $cobro = Cobro::create($validator->validated());
        return response()->json($cobro, 201);
    }

    public function update(Request $request, $id)
    {
        $cobro = Cobro::find($id);
        if(!$cobro)
            {
                return response()->json(['message' => 'Cobro no encontrada.'], 404);
            }
        $validator = Validator::make($request->all(), [
            'alumno_id' => 'sometimes|required|exists:users,id',
            'perfil_cobro_id' => 'sometimes|required|exists:perfiles_cobro,id',
            'mes' => 'sometimes|required|string|max:255',
            'ciclo_escolar' => 'sometimes|required|string|max:255',
            'caja_id' => 'nullable|exists:cajas,id',
            'monto' => 'sometimes|required|numeric|min:0',
            'descuento' => 'sometimes|nullable|numeric|min:0',
            'fecha_limite_pago' => 'sometimes|nullable|date',
            'pagado' => 'sometimes|required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $cobro->update($validator->validated());
        return response()->json($cobro);
    }

    public function destroy($id)
    {
        $cobro = Cobro::find($id);
        if(!$cobro)
            {
                return response()->json(['message' => 'Cobro no encontrada.'], 404);
            }

         $cobro->delete();
         return response()->json(['message' => 'Cobro eliminada exitosamente.']);
    }
}
