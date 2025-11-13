<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AlumnoDato;
use App\Models\Cobro;
use App\Models\Pago;
use App\Models\PerfilCobro;
use App\Models\User;
use App\Models\Beca;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

// Librerías opcionales (asegúrate de instalarlas)
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class FinanzasController extends Controller
{
    /**
     * 📊 Resumen general para el dashboard.
     */
    public function resumenGeneral()
    {
        $totalCobros = Cobro::sum('monto');
        $totalPagos = Pago::sum('monto');
        $totalDescuentos = Cobro::sum('descuento');
        $pendientes = Cobro::where('pagado', false)->count();
        $pagados = Cobro::where('pagado', true)->count();

        $becasActivas = Beca::where('status', true)->count();
        $becasInactivas = Beca::where('status', false)->count();

        return response()->json([
            'totales' => [
                'cobros' => $totalCobros,
                'pagos' => $totalPagos,
                'descuentos' => $totalDescuentos,
            ],
            'cobros' => [
                'pagados' => $pagados,
                'pendientes' => $pendientes,
            ],
            'becas' => [
                'activas' => $becasActivas,
                'inactivas' => $becasInactivas,
            ],
        ]);
    }

    /**
     * 📅 Ingresos por mes del año actual.
     */
    public function ingresosPorMes()
    {
        $year = Carbon::now()->year;

        $ingresos = Pago::select(
            DB::raw('MONTH(fecha_pago) as mes'),
            DB::raw('SUM(monto) as total')
        )
        ->whereYear('fecha_pago', $year)
        ->groupBy('mes')
        ->orderBy('mes')
        ->get();

        // Formato para frontend (nombre del mes)
        $ingresosFormateados = $ingresos->map(function ($item) {
            return [
                'mes' => Carbon::create()->month($item->mes)->translatedFormat('F'),
                'total' => $item->total,
            ];
        });

        return response()->json($ingresosFormateados);
    }

    /**
     * 🎓 Descuentos agrupados por tipo de beca.
     */
    public function descuentosPorBeca()
    {
        $descuentos = DB::table('cobros')
            ->join('users', 'cobros.alumno_id', '=', 'users.id')
            ->join('alumno_datos', 'users.id', '=', 'alumno_datos.user_id')
            ->join('becas', 'alumno_datos.beca_id', '=', 'becas.id')
            ->select('becas.nombre as beca', DB::raw('SUM(cobros.descuento) as total_descuento'))
            ->groupBy('becas.nombre')
            ->orderByDesc('total_descuento')
            ->get();

        return response()->json($descuentos);
    }

    /**
     * 👤 Detalle financiero por alumno.
     */
    public function detalleAlumno($id)
    {
        $alumno = User::find($id);

        if (!$alumno) {
            return response()->json(['message' => 'Alumno no encontrado.'], 404);
        }

        $cobros = Cobro::where('alumno_id', $id)->get();
        $pagos = Pago::where('user_id', $id)->get();

        return response()->json([
            'alumno' => $alumno,
            'cobros' => $cobros,
            'pagos' => $pagos,
        ]);
    }

    /**
     * 📋 Reporte financiero detallado (para tablas en frontend).
     */
    public function reporteFinanciero()
    {
        $reporte = DB::table('pagos')
            ->join('cobros', 'pagos.cobro_id', '=', 'cobros.id')
            ->join('users', 'pagos.user_id', '=', 'users.id')
            ->select(
                'users.name as alumno',
                'pagos.folio',
                'pagos.monto',
                'pagos.fecha_pago',
                'pagos.metodo_pago',
                'pagos.tipo',
                'cobros.mes',
                'cobros.ciclo_escolar'
            )
            ->orderByDesc('pagos.fecha_pago')
            ->get();

        return response()->json($reporte);
    }

    /**
     * 📄 Exportar reporte a PDF.
     */
    public function exportarPDF()
    {
        $reporte = DB::table('pagos')
            ->join('cobros', 'pagos.cobro_id', '=', 'cobros.id')
            ->join('users', 'pagos.user_id', '=', 'users.id')
            ->select(
                'users.name as alumno',
                'pagos.folio',
                'pagos.monto',
                'pagos.fecha_pago',
                'pagos.metodo_pago',
                'pagos.tipo',
                'cobros.mes',
                'cobros.ciclo_escolar'
            )
            ->orderByDesc('pagos.fecha_pago')
            ->get();

        $pdf = Pdf::loadView('reportes.finanzas_pdf', ['reporte' => $reporte]);
        return $pdf->download('reporte_finanzas.pdf');
    }

    /**
     * 📊 Exportar reporte a Excel.
     */
    public function exportarExcel()
    {
        $reporte = DB::table('pagos')
            ->join('cobros', 'pagos.cobro_id', '=', 'cobros.id')
            ->join('users', 'pagos.user_id', '=', 'users.id')
            ->select(
                'users.name as Alumno',
                'pagos.folio as Folio',
                'pagos.monto as Monto',
                'pagos.fecha_pago as Fecha_Pago',
                'pagos.metodo_pago as Metodo_Pago',
                'pagos.tipo as Tipo',
                'cobros.mes as Mes',
                'cobros.ciclo_escolar as Ciclo_Escolar'
            )
            ->orderByDesc('pagos.fecha_pago')
            ->get()
            ->toArray();

        $export = new class($reporte) implements \Maatwebsite\Excel\Concerns\FromArray {
            protected $data;
            public function __construct(array $data) { $this->data = $data; }
            public function array(): array { return $this->data; }
        };

        return Excel::download($export, 'reporte_finanzas.xlsx');
    }
}
