<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cargos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('users')->onDelete('cascade');
            $table->enum('tipo', ['inscripcion', 'colegiatura', 'otro']);
            $table->foreignId('registration_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('colegiatura_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('otro_cobro_id')->nullable()->constrained('otros_cobros')->onDelete('cascade');
            $table->decimal('cantidad', 8, 2);
            $table->decimal('descuento', 8, 2)->default(0);
            $table->decimal('total', 8, 2);
            $table->date('fecha_cargo');
            $table->date('fecha_limite_pago')->nullable();
            $table->boolean('pagado')->default(false);
            $table->timestamps();
        });

        // Agregar el trigger para validar que solo un tipo de cargo esté presente
        DB::unprepared('
            CREATE TRIGGER check_cargo_tipo BEFORE INSERT ON cargos
            FOR EACH ROW
            BEGIN
                DECLARE count_not_null INT;
                SET count_not_null = 0;

                IF NEW.registration_id IS NOT NULL THEN
                    SET count_not_null = count_not_null + 1;
                END IF;

                IF NEW.colegiatura_id IS NOT NULL THEN
                    SET count_not_null = count_not_null + 1;
                END IF;

                IF NEW.otro_cobro_id IS NOT NULL THEN
                    SET count_not_null = count_not_null + 1;
                END IF;

                IF count_not_null != 1 THEN
                    SIGNAL SQLSTATE "45000"
                    SET MESSAGE_TEXT = "Solo debe haber un tipo de cargo presente";
                END IF;
            END
        ');
    }

    public function down(): void
    {
        // Eliminar el trigger primero
        DB::unprepared('DROP TRIGGER IF EXISTS check_cargo_tipo');

        // Luego eliminar la tabla
        Schema::dropIfExists('cargos');
    }
};
