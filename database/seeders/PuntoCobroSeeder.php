<?php

namespace Database\Seeders;

use App\Models\Banco;
use App\Models\Caja;
use App\Models\Cobro;
use App\Models\CorteCaja;
use App\Models\Otro_Cobro;
use App\Models\Recibo;
use App\Models\Salida;
use App\Models\TipoPago;
use App\Models\User;
use App\Models\ComprobantePago;
use App\Models\CicloEscolar;
use App\Models\Nivel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PuntoCobroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $campusId = 1; // Asumiendo que existe campus con ID 1
        
        // Obtener usuarios necesarios
        $contador = User::where('rols_id', 4)->first();
        if (!$contador) {
            $contador = User::where('rols_id', 1)->first(); // Fallback a admin
        }
        
        $alumnos = User::where('rols_id', 3)->get();
        if ($alumnos->isEmpty()) {
            $this->command->warn('No hay alumnos en la base de datos. Por favor ejecuta UserSeeder primero.');
            return;
        }

        // 1. Crear Tipos de Pago
        $this->command->info('Creando tipos de pago...');
        $tiposPago = [
            ['codigo' => 'EFECTIVO', 'nombre' => 'Efectivo', 'activo' => true],
            ['codigo' => 'TRANSFERENCIA', 'nombre' => 'Transferencia Bancaria', 'activo' => true],
            ['codigo' => 'TARJETA', 'nombre' => 'Tarjeta de Débito/Crédito', 'activo' => true],
            ['codigo' => 'CHEQUE', 'nombre' => 'Cheque', 'activo' => true],
            ['codigo' => 'DEPOSITO', 'nombre' => 'Depósito Bancario', 'activo' => true],
        ];

        $tiposPagoIds = [];
        foreach ($tiposPago as $tipo) {
            $tipoPago = TipoPago::firstOrCreate(
                ['codigo' => $tipo['codigo']],
                $tipo
            );
            $tiposPagoIds[] = $tipoPago->id;
        }

        // 2. Crear Bancos
        $this->command->info('Creando bancos...');
        $bancos = [
            ['nombre' => 'Banco Santander', 'activo' => true],
            ['nombre' => 'BBVA Bancomer', 'activo' => true],
            ['nombre' => 'Banamex', 'activo' => true],
            ['nombre' => 'HSBC', 'activo' => true],
            ['nombre' => 'Banco Azteca', 'activo' => true],
        ];

        $bancosIds = [];
        foreach ($bancos as $banco) {
            $bancoModel = Banco::firstOrCreate(
                ['nombre' => $banco['nombre']],
                $banco
            );
            $bancosIds[] = $bancoModel->id;
        }

        // 3. Crear Cajas
        $this->command->info('Creando cajas...');
        $cajas = [
            [
                'nombre' => 'Caja Principal',
                'responsable_id' => $contador->id,
                'descripcion' => 'Caja principal de recepción',
                'activa' => true,
                'campus_id' => $campusId,
            ],
            [
                'nombre' => 'Caja Secundaria',
                'responsable_id' => $contador->id,
                'descripcion' => 'Caja secundaria para altas de cobro',
                'activa' => true,
                'campus_id' => $campusId,
            ],
        ];

        $cajasIds = [];
        foreach ($cajas as $caja) {
            $cajaModel = Caja::firstOrCreate(
                ['nombre' => $caja['nombre'], 'campus_id' => $campusId],
                $caja
            );
            $cajasIds[] = $cajaModel->id;
        }

        // 4. Crear Cortes de Caja
        $this->command->info('Creando cortes de caja...');
        $cortes = [];
        
        // Generar números únicos para los cortes
        $fechaAyer = date('Ymd', strtotime('-1 day'));
        $fechaHoy = date('Ymd');
        
        // Verificar si ya existen cortes y generar números únicos
        $ultimoCorteAyer = CorteCaja::where('numero_corte', 'like', "CORTE-{$fechaAyer}-%")
            ->orderBy('numero_corte', 'desc')
            ->first();
        
        $ultimoCorteHoy = CorteCaja::where('numero_corte', 'like', "CORTE-{$fechaHoy}-%")
            ->orderBy('numero_corte', 'desc')
            ->first();
        
        $sufijoAyer = '001';
        $sufijoHoy1 = '001';
        $sufijoHoy2 = '002';
        
        if ($ultimoCorteAyer) {
            $partes = explode('-', $ultimoCorteAyer->numero_corte);
            $ultimoNum = intval(end($partes));
            $sufijoAyer = str_pad($ultimoNum + 1, 3, '0', STR_PAD_LEFT);
        }
        
        if ($ultimoCorteHoy) {
            $partes = explode('-', $ultimoCorteHoy->numero_corte);
            $ultimoNum = intval(end($partes));
            $sufijoHoy1 = str_pad($ultimoNum + 1, 3, '0', STR_PAD_LEFT);
            $sufijoHoy2 = str_pad($ultimoNum + 2, 3, '0', STR_PAD_LEFT);
        }
        
        // Corte cerrado de ayer
        $corteCerrado = CorteCaja::firstOrCreate(
            [
                'numero_corte' => "CORTE-{$fechaAyer}-{$sufijoAyer}",
                'caja_id' => $cajasIds[0],
            ],
            [
                'user_id' => $contador->id,
                'fecha_corte' => now()->subDay(),
                'fecha_inicio' => now()->subDay()->setTime(8, 0),
                'fecha_fin' => now()->subDay()->setTime(18, 0),
                'monto_inicial' => 5000.00,
                'monto_final' => 12500.00,
                'total_ingresos' => 8500.00,
                'total_salidas' => 1000.00,
                'estado' => 'cerrado',
                'campus_id' => $campusId,
            ]
        );
        $cortes[] = $corteCerrado;

        // Corte abierto de hoy
        $corteAbierto = CorteCaja::firstOrCreate(
            [
                'numero_corte' => "CORTE-{$fechaHoy}-{$sufijoHoy1}",
                'caja_id' => $cajasIds[0],
            ],
            [
                'user_id' => $contador->id,
                'fecha_corte' => now(),
                'fecha_inicio' => now()->setTime(8, 0),
                'fecha_fin' => null,
                'monto_inicial' => 5000.00,
                'monto_final' => null,
                'total_ingresos' => 2500.00,
                'total_salidas' => 300.00,
                'estado' => 'abierto',
                'campus_id' => $campusId,
            ]
        );

        // Corte abierto en caja secundaria
        $corteAbierto2 = CorteCaja::firstOrCreate(
            [
                'numero_corte' => "CORTE-{$fechaHoy}-{$sufijoHoy2}",
                'caja_id' => $cajasIds[1],
            ],
            [
                'user_id' => $contador->id,
                'fecha_corte' => now(),
                'fecha_inicio' => now()->setTime(9, 0),
                'fecha_fin' => null,
                'monto_inicial' => 3000.00,
                'monto_final' => null,
                'total_ingresos' => 1500.00,
                'total_salidas' => 0.00,
                'estado' => 'abierto',
                'campus_id' => $campusId,
            ]
        );

        // 5. Crear Otros Cobros
        $this->command->info('Creando otros cobros...');
        $nivel = Nivel::first();
        $otrosCobros = [
            [
                'nombre' => 'Seguro Escolar',
                'cantidad' => 500.00,
                'aplicacion' => 'institucion', // Valores válidos: institucion, nivel, grupo, alumno
                'nivel_id' => null,
                'grado_grupo' => null,
                'alumno_id' => null,
                'activo' => true,
                'campus_id' => $campusId,
            ],
            [
                'nombre' => 'Material Didáctico',
                'cantidad' => 300.00,
                'aplicacion' => 'nivel', // Aplica a un nivel específico
                'nivel_id' => $nivel ? $nivel->id : null,
                'grado_grupo' => null,
                'alumno_id' => null,
                'activo' => true,
                'campus_id' => $campusId,
            ],
            [
                'nombre' => 'Examen de Admisión',
                'cantidad' => 800.00,
                'aplicacion' => 'institucion', // Aplica a toda la institución
                'nivel_id' => null,
                'grado_grupo' => null,
                'alumno_id' => null,
                'activo' => true,
                'campus_id' => $campusId,
            ],
        ];

        $otrosCobrosIds = [];
        foreach ($otrosCobros as $otroCobro) {
            $otroCobroModel = Otro_Cobro::create($otroCobro);
            $otrosCobrosIds[] = $otroCobroModel->id;
        }

        // 6. Crear Cobros (Colegiaturas) para algunos alumnos
        $this->command->info('Creando cobros (colegiaturas)...');
        $cicloEscolar = CicloEscolar::first();
        $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio'];
        
        foreach ($alumnos->take(5) as $index => $alumno) {
            foreach ($meses as $mesIndex => $mes) {
                $fechaLimite = now()->addMonths($mesIndex)->startOfMonth()->addDays(9);
                
                Cobro::create([
                    'alumno_id' => $alumno->id,
                    'registration_id' => null,
                    'otro_cobro_id' => null,
                    'caja_id' => $cajasIds[0],
                    'mes' => $mes,
                    'ciclo_escolar_id' => $cicloEscolar ? $cicloEscolar->id : null,
                    'monto_original' => 2500.00,
                    'beca_aplicada' => 0.00,
                    'descuento_aplicado' => $index % 3 === 0 ? 250.00 : 0.00, // Algunos con descuento
                    'total' => $index % 3 === 0 ? 2250.00 : 2500.00,
                    'fecha_limite_pago' => $fechaLimite,
                    'pagado' => $mesIndex < 2, // Enero y Febrero pagados
                    'campus_id' => $campusId,
                ]);
            }
        }

        // 7. Crear Otros Cobros para alumnos
        foreach ($alumnos->take(3) as $alumno) {
            Cobro::create([
                'alumno_id' => $alumno->id,
                'registration_id' => null,
                'otro_cobro_id' => $otrosCobrosIds[0], // Seguro Escolar
                'caja_id' => $cajasIds[0],
                'mes' => null,
                'ciclo_escolar_id' => $cicloEscolar ? $cicloEscolar->id : null,
                'monto_original' => 500.00,
                'beca_aplicada' => 0.00,
                'descuento_aplicado' => 0.00,
                'total' => 500.00,
                'fecha_limite_pago' => now()->addDays(30),
                'pagado' => false,
                'campus_id' => $campusId,
            ]);
        }

        // 8. Crear Recibos de ejemplo
        $this->command->info('Creando recibos...');
        foreach ($alumnos->take(3) as $index => $alumno) {
            $recibo = Recibo::create([
                'numero_recibo' => 'REC-' . date('Ymd') . '-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'alumno_id' => $alumno->id,
                'caja_id' => $cajasIds[0],
                'corte_caja_id' => $corteAbierto->id,
                'user_id' => $contador->id,
                'monto_total' => 3000.00 + ($index * 500),
                'fecha_emision' => now(),
                'fecha_pago' => now(),
                'tipo_pago_id' => $tiposPagoIds[$index % count($tiposPagoIds)],
                'facturado' => $index % 2 === 0,
                'estado' => 'activo',
                'comentario' => 'Pago de colegiatura mensual',
                'banco_id' => $index % 2 === 0 ? $bancosIds[$index % count($bancosIds)] : null,
                'campus_id' => $campusId,
                'especial' => false,
            ]);

            // Crear relaciones de recibos (simuladas con tablas pivot)
            // Nota: Estas tablas pivot se crearían normalmente cuando se guarda el recibo
        }

        // 9. Crear Salidas
        $this->command->info('Creando salidas...');
        $salidas = [
            [
                'corte_caja_id' => $corteAbierto->id,
                'tipo_pago_id' => $tiposPagoIds[0], // Efectivo
                'cantidad' => 200.00,
                'concepto' => 'Compra de material de oficina',
                'fecha' => now(),
                'hora' => now()->format('H:i:s'),
                'entrega_id' => $contador->id,
                'recibe_id' => null,
                'nombre_recibe' => 'Proveedor ABC',
                'observacion' => 'Material para oficina administrativa',
                'campus_id' => $campusId,
            ],
            [
                'corte_caja_id' => $corteAbierto->id,
                'tipo_pago_id' => $tiposPagoIds[0], // Efectivo
                'cantidad' => 100.00,
                'concepto' => 'Pago de servicios',
                'fecha' => now(),
                'hora' => now()->format('H:i:s'),
                'entrega_id' => $contador->id,
                'recibe_id' => $alumnos->first()->id,
                'nombre_recibe' => $alumnos->first()->name . ' ' . $alumnos->first()->lastname,
                'observacion' => 'Reembolso de gastos',
                'campus_id' => $campusId,
            ],
        ];

        foreach ($salidas as $salida) {
            Salida::create($salida);
        }

        // 10. Crear Comprobantes de Pago
        $this->command->info('Creando comprobantes de pago...');
        foreach ($alumnos->take(2) as $index => $alumno) {
            ComprobantePago::create([
                'alumno_id' => $alumno->id,
                'archivo_path' => 'comprobantes/comprobante-' . $alumno->id . '-' . time() . '.pdf',
                'fecha_subida' => now()->subDays($index),
                'estado' => $index === 0 ? 'pendiente' : 'aprobado',
                'recibo_id' => $index === 1 ? Recibo::first()->id : null,
                'observaciones' => $index === 1 ? 'Comprobante verificado correctamente' : null,
                'campus_id' => $campusId,
            ]);
        }

        $this->command->info('¡Seeder de Punto de Cobro completado exitosamente!');
        $this->command->info('Datos creados:');
        $this->command->info('- ' . TipoPago::count() . ' tipos de pago');
        $this->command->info('- ' . Banco::count() . ' bancos');
        $this->command->info('- ' . Caja::count() . ' cajas');
        $this->command->info('- ' . CorteCaja::count() . ' cortes de caja');
        $this->command->info('- ' . Cobro::count() . ' cobros');
        $this->command->info('- ' . Recibo::count() . ' recibos');
        $this->command->info('- ' . Salida::count() . ' salidas');
        $this->command->info('- ' . ComprobantePago::count() . ' comprobantes de pago');
    }
}

