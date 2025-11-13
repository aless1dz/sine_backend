<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cobro;
use App\Models\Pago;
use App\Models\Beca;
use App\Models\Descuento;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class EstadoCuentaController extends Controller
{
    /**
     * Lista de alumnos (solo estudiantes)
     */
    public function index()
    {
        $alumnos = User::where('rols_id', 3) // Rol estudiante
            ->where('status', true)
            ->select('id', 'name', 'lastname', 'matricula', 'email')
            ->orderBy('lastname')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Lista de alumnos obtenida correctamente',
            'data' => $alumnos
        ]);
    }

    /**
     * Estado de cuenta completo de un alumno (para contador)
     */
    public function show($id)
    {
        $alumno = User::findOrFail($id);

        // Usar la misma lógica que miEstadoCuenta
        $cobros = Cobro::where('alumno_id', $alumno->id)
            ->orderBy('fecha_limite_pago', 'asc')
            ->get();

        $cobrosProcesados = $cobros->map(function ($cobro) {
            $estado = $cobro->pagado ? 'Pagado' : 'Pendiente';
            $pagado = $cobro->pagado ? $cobro->total : 0;
            $restante = $cobro->total - $pagado;

            return [
                'id' => $cobro->id,
                'concepto' => $cobro->mes ?? 'Sin concepto',
                'monto_original' => (float) $cobro->monto_original,
                'monto_final' => (float) $cobro->total,
                'pagado' => (float) $pagado,
                'restante' => (float) $restante,
                'fecha_emision' => $cobro->fecha_emision ?? $cobro->created_at,
                'fecha_pago' => $cobro->pagado ? $cobro->updated_at : null,
                'estado' => $estado,
            ];
        });

        $totales = [
            'original' => round($cobros->sum('monto_original'), 2),
            'final' => round($cobros->sum('total'), 2),
            'pagado' => round($cobros->where('pagado', 1)->sum('total'), 2),
            'restante' => round($cobros->where('pagado', 0)->sum('total'), 2),
        ];

        return response()->json([
            'status' => true,
            'alumno' => [
                'id' => $alumno->id,
                'name' => $alumno->name,
                'lastname' => $alumno->lastname,
                'matricula' => $alumno->matricula,
            ],
            'cobros' => $cobrosProcesados,
            'totales' => $totales,
        ]);
    }

    /**
     * Generar PDF del kardex financiero
     */
    public function generarKardexPDF($id)
    {
        $data = $this->show($id)->getData(true);
        $pdf = Pdf::loadView('pdf.kardex_financiero', $data);
        return $pdf->download('kardex_financiero_'.$data['alumno']['matricula'].'.pdf');
    }

    /**
     * Estado de cuenta del alumno autenticado
     */
    public function miEstadoCuenta()
    {
        $alumno = Auth::user();

        $cobros = Cobro::where('alumno_id', $alumno->id)
            ->orderBy('fecha_limite_pago', 'asc')
            ->get();

        $cobrosProcesados = $cobros->map(function ($cobro) {
            $estado = $cobro->pagado ? 'Pagado' : 'Pendiente';
            $pagado = $cobro->pagado ? $cobro->total : 0;
            $restante = $cobro->total - $pagado;

            return [
                'id' => $cobro->id,
                'concepto' => $cobro->mes ?? 'Sin concepto',
                'monto_original' => (float) $cobro->monto_original,
                'monto_final' => (float) $cobro->total,
                'pagado' => (float) $pagado,
                'restante' => (float) $restante,
                'fecha_emision' => $cobro->fecha_emision ?? $cobro->created_at,
                'fecha_pago' => $cobro->pagado ? $cobro->updated_at : null,
                'estado' => $estado,
            ];
        });

        $totales = [
            'original' => round($cobros->sum('monto_original'), 2),
            'final' => round($cobros->sum('total'), 2),
            'pagado' => round($cobros->where('pagado', 1)->sum('total'), 2),
            'restante' => round($cobros->where('pagado', 0)->sum('total'), 2),
        ];

        return response()->json([
            'status' => true,
            'alumno' => [
                'id' => $alumno->id,
                'name' => $alumno->name,
                'lastname' => $alumno->lastname,
                'matricula' => $alumno->matricula,
            ],
            'cobros' => $cobrosProcesados,
            'totales' => $totales,
        ]);
    }
}
