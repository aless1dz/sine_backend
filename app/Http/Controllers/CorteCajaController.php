<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CorteCaja;
use App\Models\Caja;
use App\Models\Recibo;
use App\Models\Salida;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class CorteCajaController extends Controller
{
    /**
     * Listar cortes de caja
     */
    public function index(Request $request)
    {
        $query = CorteCaja::with(['caja', 'usuario']);

        if ($request->has('caja_id')) {
            $query->where('caja_id', $request->caja_id);
        }

        if ($request->has('numero_corte')) {
            $query->where('numero_corte', 'like', '%' . $request->numero_corte . '%');
        }

        if ($request->has('fecha_corte')) {
            $query->where('fecha_corte', $request->fecha_corte);
        }

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        $cortes = $query->orderBy('created_at', 'desc')->paginate(50);
        return response()->json($cortes);
    }

    /**
     * Mostrar un corte de caja
     */
    public function show($id)
    {
        $corte = CorteCaja::with([
            'caja',
            'usuario',
            'recibos.alumno',
            'salidas'
        ])->find($id);

        if (!$corte) {
            return response()->json(['message' => 'Corte de caja no encontrado.'], 404);
        }

        return response()->json($corte);
    }

    /**
     * Crear un nuevo corte de caja
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'caja_id' => 'required|exists:cajas,id',
            'monto_inicial' => 'required|numeric|min:0',
            'fecha_corte' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verificar que no haya un corte abierto para esta caja
        $corteAbierto = CorteCaja::where('caja_id', $request->caja_id)
            ->where('estado', 'abierto')
            ->first();

        if ($corteAbierto) {
            return response()->json([
                'message' => 'Ya existe un corte de caja abierto para esta caja.'
            ], 400);
        }

        $numeroCorte = $this->generarNumeroCorte($request->caja_id);

        $corte = CorteCaja::create([
            'numero_corte' => $numeroCorte,
            'caja_id' => $request->caja_id,
            'user_id' => $request->user()->id,
            'fecha_corte' => $request->fecha_corte,
            'fecha_inicio' => now(),
            'monto_inicial' => $request->monto_inicial,
            'estado' => 'abierto',
            'campus_id' => $request->user()->campus_id,
        ]);

        return response()->json([
            'message' => 'Corte de caja creado exitosamente.',
            'data' => $corte->load(['caja', 'usuario'])
        ], 201);
    }

    /**
     * Cerrar un corte de caja
     */
    public function cerrar(Request $request, $id)
    {
        $corte = CorteCaja::find($id);

        if (!$corte) {
            return response()->json(['message' => 'Corte de caja no encontrado.'], 404);
        }

        if ($corte->estado === 'cerrado') {
            return response()->json(['message' => 'El corte de caja ya está cerrado.'], 400);
        }

        DB::beginTransaction();
        try {
            // Calcular totales
            $totalIngresos = Recibo::where('corte_caja_id', $id)
                ->where('estado', '!=', 'cancelado')
                ->sum('monto_total');

            $totalSalidas = Salida::where('corte_caja_id', $id)->sum('cantidad');

            $montoFinal = $corte->monto_inicial + $totalIngresos - $totalSalidas;

            $corte->update([
                'fecha_fin' => now(),
                'total_ingresos' => $totalIngresos,
                'total_salidas' => $totalSalidas,
                'monto_final' => $montoFinal,
                'estado' => 'cerrado',
            ]);

            DB::commit();
            return response()->json([
                'message' => 'Corte de caja cerrado exitosamente.',
                'data' => $corte->load(['caja', 'usuario', 'recibos', 'salidas'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al cerrar el corte: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Generar número de corte único
     */
    private function generarNumeroCorte($cajaId)
    {
        $ultimoCorte = CorteCaja::where('caja_id', $cajaId)
            ->orderBy('numero_corte', 'desc')
            ->first();

        if ($ultimoCorte) {
            $numero = (int) $ultimoCorte->numero_corte;
            return str_pad($numero + 1, 5, '0', STR_PAD_LEFT);
        }

        return '00001';
    }

    /**
     * Obtener corte abierto de una caja
     */
    public function corteAbierto($cajaId)
    {
        $corte = CorteCaja::with(['caja', 'usuario', 'recibos', 'salidas'])
            ->where('caja_id', $cajaId)
            ->where('estado', 'abierto')
            ->first();

        if (!$corte) {
            return response()->json(['message' => 'No hay corte abierto para esta caja.'], 404);
        }

        return response()->json($corte);
    }
}
