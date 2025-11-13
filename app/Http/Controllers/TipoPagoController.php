<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoPago;
use Illuminate\Support\Facades\Validator;

class TipoPagoController extends Controller
{
    /**
     * Listar tipos de pago
     */
    public function index()
    {
        $tipos = TipoPago::where('activo', true)->get();
        return response()->json($tipos);
    }

    /**
     * Mostrar un tipo de pago
     */
    public function show($id)
    {
        $tipo = TipoPago::find($id);

        if (!$tipo) {
            return response()->json(['message' => 'Tipo de pago no encontrado.'], 404);
        }

        return response()->json($tipo);
    }

    /**
     * Crear un nuevo tipo de pago
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'codigo' => 'required|string|max:255',
            'nombre' => 'required|string|max:255',
            'activo' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $tipo = TipoPago::create($validator->validated());

        return response()->json([
            'message' => 'Tipo de pago creado exitosamente.',
            'data' => $tipo
        ], 201);
    }

    /**
     * Actualizar un tipo de pago
     */
    public function update(Request $request, $id)
    {
        $tipo = TipoPago::find($id);

        if (!$tipo) {
            return response()->json(['message' => 'Tipo de pago no encontrado.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'codigo' => 'sometimes|required|string|max:255',
            'nombre' => 'sometimes|required|string|max:255',
            'activo' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $tipo->update($validator->validated());

        return response()->json([
            'message' => 'Tipo de pago actualizado exitosamente.',
            'data' => $tipo
        ]);
    }

    /**
     * Eliminar un tipo de pago
     */
    public function destroy($id)
    {
        $tipo = TipoPago::find($id);

        if (!$tipo) {
            return response()->json(['message' => 'Tipo de pago no encontrado.'], 404);
        }

        $tipo->delete();

        return response()->json(['message' => 'Tipo de pago eliminado exitosamente.']);
    }
}
