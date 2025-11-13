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
        Schema::create('recibos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_recibo')->unique();
            $table->foreignId('alumno_id')->constrained('users');
            $table->foreignId('caja_id')->constrained('cajas');
            $table->foreignId('user_id')->constrained('users'); // usuario que creó el recibo
            $table->decimal('monto_total', 10, 2);
            $table->date('fecha_emision');
            $table->date('fecha_pago');
            $table->foreignId('tipo_pago_id')->nullable()->constrained('tipos_pago');
            $table->boolean('facturado')->default(false);
            $table->string('estado')->default('activo'); // activo, cancelado, en espera de facturación
            $table->string('folio_cajas')->nullable();
            $table->text('comentario')->nullable();
            $table->string('folio_respaldo')->nullable();
            $table->date('fecha_folio_respaldo')->nullable();
            $table->foreignId('banco_id')->nullable()->constrained('bancos');
            $table->foreignId('corte_caja_id')->nullable()->constrained('cortes_caja');
            $table->boolean('especial')->default(false);
            $table->foreignId('campus_id')->constrained('campus');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recibos');
    }
};
