<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banco;
use Illuminate\Support\Facades\Validator;

class BancoController extends Controller
{
    /**
     * Listar bancos
     */
    public function index()
    {
        $bancos = Banco::where('activo', true)->get();
        return response()->json($bancos);
    }

    /**
     * Mostrar un banco
     */
    public function show($id)
    {
        $banco = Banco::find($id);

        if (!$banco) {
            return response()->json(['message' => 'Banco no encontrado.'], 404);
        }

        return response()->json($banco);
    }

    /**
     * Crear un nuevo banco
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'activo' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $banco = Banco::create($validator->validated());

        return response()->json([
            'message' => 'Banco creado exitosamente.',
            'data' => $banco
        ], 201);
    }

    /**
     * Actualizar un banco
     */
    public function update(Request $request, $id)
    {
        $banco = Banco::find($id);

        if (!$banco) {
            return response()->json(['message' => 'Banco no encontrado.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|required|string|max:255',
            'activo' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $banco->update($validator->validated());

        return response()->json([
            'message' => 'Banco actualizado exitosamente.',
            'data' => $banco
        ]);
    }

    /**
     * Eliminar un banco
     */
    public function destroy($id)
    {
        $banco = Banco::find($id);

        if (!$banco) {
            return response()->json(['message' => 'Banco no encontrado.'], 404);
        }

        $banco->delete();

        return response()->json(['message' => 'Banco eliminado exitosamente.']);
    }
}
