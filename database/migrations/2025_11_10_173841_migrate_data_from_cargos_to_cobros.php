<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Registration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
                DB::transaction(function () {
                    // Migrate data from 'cargos' table
                    if (Schema::hasTable('cargos')) {
                        $cargos = DB::table('cargos')->where('tipo', 'inscripcion')->get();

                        foreach ($cargos as $cargo) {
                            // Find campus_id from the related registration
                            $registration = Registration::find($cargo->registration_id);
                            $campus_id = $registration ? $registration->campus_id : null;

                            DB::table('cobros')->insert([
                                'alumno_id' => $cargo->alumno_id,
                                'registration_id' => $cargo->registration_id,
                                'monto_original' => $cargo->cantidad,
                                'total' => $cargo->total ?? $cargo->cantidad, // Handle if total is not present
                                'fecha_emision' => $cargo->fecha_cargo,
                                'fecha_limite_pago' => $cargo->fecha_limite_pago,
                                'pagado' => $cargo->pagado,
                                'campus_id' => $campus_id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }

                    // Migrate data from 'cargo_inscripcions' table
                    if (Schema::hasTable('cargo_inscripcions')) {
                        $cargo_inscripcions = DB::table('cargo_inscripcions')->get();

                        foreach ($cargo_inscripcions as $cargo) {
                            $registration = Registration::find($cargo->registration_id);
                            $campus_id = $registration ? $registration->campus_id : null;

                            // Avoid creating duplicates if the same charge was already migrated from 'cargos'
                            $exists = DB::table('cobros')
                                ->where('registration_id', $cargo->registration_id)
                                ->where('alumno_id', $cargo->alumno_id)
                                ->exists();

                            if (!$exists) {
                                DB::table('cobros')->insert([
                                    'alumno_id' => $cargo->alumno_id,
                                    'registration_id' => $cargo->registration_id,
                                    'monto_original' => $cargo->cantidad,
                                    'total' => $cargo->cantidad,
                                    'fecha_emision' => $cargo->fecha_cargo,
                                    'fecha_limite_pago' => null, // Not present in cargo_inscripcions
                                    'pagado' => $cargo->pagado,
                                    'campus_id' => $campus_id,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                            }
                        }
                    }
                });

                // Drop the old tables
                Schema::dropIfExists('cargos');
                Schema::dropIfExists('cargo_inscripcions');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This down method will restore the table structure but will not restore the data.
        Schema::create('cargos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('users');
            $table->string('tipo');
            $table->foreignId('registration_id')->nullable()->constrained('registrations');
            $table->foreignId('colegiatura_id')->nullable()->constrained('colegiaturas');
            $table->foreignId('otro_cobro_id')->nullable()->constrained('otro_cobros');
            $table->decimal('cantidad', 8, 2);
            $table->decimal('descuento', 8, 2)->default(0);
            $table->decimal('total', 8, 2);
            $table->date('fecha_cargo');
            $table->date('fecha_limite_pago')->nullable();
            $table->boolean('pagado')->default(false);
            $table->timestamps();
        });

        Schema::create('cargo_inscripcions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('registrations');
            $table->foreignId('alumno_id')->constrained('users');
            $table->decimal('cantidad', 8, 2);
            $table->date('fecha_cargo');
            $table->boolean('pagado')->default(false);
            $table->timestamps();
        });
    }
};
