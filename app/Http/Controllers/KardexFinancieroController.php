<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cobro;
use App\Models\Pago;
use Barryvdh\DomPDF\Facade\Pdf;

class KardexFinancieroController extends Controller
{
    /**
     * Generar PDF del kardex financiero de un alumno
     */
    public function generarPDF($alumnoId)
    {
        $alumno = User::with([
            'becas' => function($q) {
                $q->where('activa', 1)->with('conceptoBeca');
            },
            'descuentos' => function($q) {
                $q->where('activa', 1)->with('motivo');
            }
        ])->findOrFail($alumnoId);

        $cobros = Cobro::with(['pagos' => function($q) {
                $q->where('confirmado', true);
            }])
            ->where('alumno_id', $alumno->id)
            ->orderBy('fecha_emision', 'asc')
            ->get();

        // Procesar cobros
        $cobrosProcesados = $cobros->map(function ($cobro) use ($alumno) {
            $beca = $alumno->becas->first();
            $descuento = $alumno->descuentos->first();

            $montoOriginal = $cobro->monto_original ?? $cobro->monto;
            $montoFinal = $montoOriginal;

            if ($beca) {
                $montoFinal -= ($montoOriginal * ($beca->porcentaje / 100));
            }

            if ($descuento) {
                if ($descuento->tipo === 'porcentaje') {
                    $montoFinal -= ($montoOriginal * ($descuento->valor / 100));
                } else {
                    $montoFinal -= $descuento->valor;
                }
            }

            $pagado = $cobro->pagos->sum('monto_pagado');
            $restante = max(0, $montoFinal - $pagado);

            return [
                'concepto' => $cobro->concepto ?? 'Cobro',
                'fecha' => $cobro->fecha_emision,
                'monto_original' => round($montoOriginal, 2),
                'beca' => $beca ? round($montoOriginal * ($beca->porcentaje / 100), 2) : 0,
                'descuento' => $descuento ? ($descuento->tipo === 'porcentaje' ? round($montoOriginal * ($descuento->valor / 100), 2) : $descuento->valor) : 0,
                'monto_final' => round($montoFinal, 2),
                'pagado' => round($pagado, 2),
                'restante' => round($restante, 2),
                'estado' => $restante == 0 ? 'Pagado' : 'Pendiente'
            ];
        });

        $totales = [
            'original' => $cobrosProcesados->sum('monto_original'),
            'becas' => $cobrosProcesados->sum('beca'),
            'descuentos' => $cobrosProcesados->sum('descuento'),
            'final' => $cobrosProcesados->sum('monto_final'),
            'pagado' => $cobrosProcesados->sum('pagado'),
            'restante' => $cobrosProcesados->sum('restante'),
        ];

        $pdf = Pdf::loadView('kardex-financiero', [
            'alumno' => $alumno,
            'cobros' => $cobrosProcesados,
            'totales' => $totales,
            'fecha_generacion' => now()->format('d/m/Y H:i')
        ]);

        return $pdf->download('kardex-financiero-'.$alumno->matricula.'.pdf');
    }
}
