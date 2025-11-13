<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComprobantePago;
use App\Models\Recibo;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ComprobantePagoController extends Controller
{
    /**
     * Listar comprobantes de pago
     */
    public function index(Request $request)
    {
        $query = ComprobantePago::with(['alumno', 'recibo']);

        if ($request->has('alumno_id')) {
            $query->where('alumno_id', $request->alumno_id);
        }

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        $comprobantes = $query->orderBy('created_at', 'desc')->paginate(50);
        return response()->json($comprobantes);
    }

    /**
     * Mostrar un comprobante de pago
     */
    public function show($id)
    {
        $comprobante = ComprobantePago::with(['alumno', 'recibo'])->find($id);

        if (!$comprobante) {
            return response()->json(['message' => 'Comprobante de pago no encontrado.'], 404);
        }

        return response()->json($comprobante);
    }

    /**
     * Subir un comprobante de pago
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alumno_id' => 'required|exists:users,id',
            'archivo' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $archivoPath = $request->file('archivo')->store('comprobantes_pago', 'public');

        $comprobante = ComprobantePago::create([
            'alumno_id' => $request->alumno_id,
            'archivo_path' => $archivoPath,
            'fecha_subida' => now(),
            'estado' => 'pendiente',
            'campus_id' => $request->user()->campus_id,
        ]);

        return response()->json([
            'message' => 'Comprobante de pago subido exitosamente.',
            'data' => $comprobante->load('alumno')
        ], 201);
    }

    /**
     * Aprobar un comprobante y crear recibo
     */
    public function aprobar(Request $request, $id)
    {
        $comprobante = ComprobantePago::with('alumno')->find($id);

        if (!$comprobante) {
            return response()->json(['message' => 'Comprobante de pago no encontrado.'], 404);
        }

        if ($comprobante->estado !== 'pendiente') {
            return response()->json([
                'message' => 'Este comprobante ya fue procesado.'
            ], 400);
        }

        // Aquí se debería llamar al método para crear el recibo desde el comprobante
        // Por ahora solo actualizamos el estado
        $comprobante->update([
            'estado' => 'aprobado',
            'observaciones' => $request->observaciones ?? null,
        ]);

        return response()->json([
            'message' => 'Comprobante aprobado. Debe crear el recibo manualmente.',
            'data' => $comprobante
        ]);
    }

    /**
     * Rechazar un comprobante
     */
    public function rechazar(Request $request, $id)
    {
        $comprobante = ComprobantePago::find($id);

        if (!$comprobante) {
            return response()->json(['message' => 'Comprobante de pago no encontrado.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'observaciones' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $comprobante->update([
            'estado' => 'rechazado',
            'observaciones' => $request->observaciones,
        ]);

        return response()->json([
            'message' => 'Comprobante rechazado exitosamente.',
            'data' => $comprobante
        ]);
    }

    /**
     * Eliminar un comprobante
     */
    public function destroy($id)
    {
        $comprobante = ComprobantePago::find($id);

        if (!$comprobante) {
            return response()->json(['message' => 'Comprobante de pago no encontrado.'], 404);
        }

        // Eliminar archivo
        if (Storage::disk('public')->exists($comprobante->archivo_path)) {
            Storage::disk('public')->delete($comprobante->archivo_path);
        }

        $comprobante->delete();

        return response()->json(['message' => 'Comprobante eliminado exitosamente.']);
    }
}
