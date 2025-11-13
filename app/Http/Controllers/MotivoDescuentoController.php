<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MotivoDescuento;
use Illuminate\Support\Facades\Validator;

class MotivoDescuentoController extends Controller
{
    public function index()
    {
        $motivos = MotivoDescuento::all();
        return response()->json($motivos);
    }

    public function show($id)
    {
        $motivo = MotivoDescuento::find($id);
        if(!$motivo) {
            return response()->json(['message' => 'Motivo no encontrado.'], 404);
        }
        return response()->json($motivo);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo guardar el motivo.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $motivo = MotivoDescuento::create($request->all());

        return response()->json($motivo, 201);
    }

    public function update(Request $request, $id)
    {
        $motivo = MotivoDescuento::where('campus_id', auth()->user()->campus_id)
            ->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'No se pudo actualizar el motivo.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $request->all();
        $data['campus_id'] = auth()->user()->campus_id;

        $motivo->update($data);

        return response()->json($motivo);
    }

    public function destroy($id)
    {
        $motivo = MotivoDescuento::where('campus_id', auth()->user()->campus_id)
            ->findOrFail($id);

        $motivo->delete();

        return response()->json(['message' => 'Motivo eliminado.']);
    }
}
