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
        Schema::create('comprobantes_pago', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('users');
            $table->string('archivo_path');
            $table->datetime('fecha_subida');
            $table->string('estado')->default('pendiente'); // pendiente, aprobado, rechazado
            $table->foreignId('recibo_id')->nullable()->constrained('recibos');
            $table->text('observaciones')->nullable();
            $table->foreignId('campus_id')->constrained('campus');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comprobantes_pago');
    }
};
