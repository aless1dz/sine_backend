<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
     Schema::create('cobros', function (Blueprint $table) {
        $table->id();
        $table->foreignId('alumno_id')->constrained('users');
        $table->foreignId('registration_id')->nullable()->constrained('registrations');
        $table->foreignId('otro_cobro_id')->nullable()->constrained('otros_cobros');
        $table->foreignId('caja_id')->nullable()->constrained('cajas');
        $table->string('mes')->nullable();
        $table->foreignId('ciclo_escolar_id')->nullable()->constrained('ciclos_escolares');
        $table->decimal('monto_original', 8, 2);
        $table->decimal('beca_aplicada', 8, 2)->default(0);
        $table->decimal('descuento_aplicado', 8, 2)->default(0);
        $table->date('fecha_emision')->nullable();
        $table->decimal('total', 8, 2);
        $table->date('fecha_limite_pago')->nullable();
        $table->boolean('pagado')->default(false);
        $table->foreignId('campus_id')->constrained('campus');
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cobros');
    }
};
