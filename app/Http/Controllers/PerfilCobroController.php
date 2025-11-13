<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PerfilCobro;
use Illuminate\Support\Facades\Validator;

class PerfilCobroController extends Controller
{

    public function index()
    {
        $perfiles = PerfilCobro::all();
        return response()->json($perfiles);
    }

    public function show($id)
    {
        $perfil = PerfilCobro::find($id);
        if(!$perfil)
            {
                return response()->json(['message' => 'Perfil de cobro no encontrado.'], 404);
            }

        return response()->json($perfil);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'activo' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $perfil = PerfilCobro::create($validator->validated());
        return response()->json($perfil, 201);
    }

    public function update(Request $request, $id)
    {
        $perfil = PerfilCobro::find($id);
        if(!$perfil)
            {
                return response()->json(['message' => 'Perfil de cobro no encontrado.'], 404);
            }
        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|required|string|max:255',
            'descripcion' => 'sometimes|nullable|string',
            'activo' => 'sometimes|required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $perfil->update($validator->validated());
        return response()->json($perfil);
    }

    public function destroy($id)
    {
        $perfil = PerfilCobro::find($id);
        if(!$perfil)
            {
                return response()->json(['message' => 'Perfil de cobro no encontrado.'], 404);
            }

         $perfil->delete();
         return response()->json(['message' => 'Perfil de cobro eliminado exitosamente.']);
    }
}
