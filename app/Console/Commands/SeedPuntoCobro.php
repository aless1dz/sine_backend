<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SeedPuntoCobro extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:seed-punto-cobro';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ejecuta el seeder de Punto de Cobro con datos de prueba';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Ejecutando seeder de Punto de Cobro...');
        
        $this->call('db:seed', [
            '--class' => 'PuntoCobroSeeder'
        ]);
        
        $this->info('¡Seeder de Punto de Cobro ejecutado exitosamente!');
    }
}
