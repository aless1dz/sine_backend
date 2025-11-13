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
        Schema::create('salidas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('corte_caja_id')->constrained('cortes_caja');
            $table->string('nombre_recibe');
            $table->string('concepto');
            $table->decimal('cantidad', 10, 2);
            $table->foreignId('tipo_pago_id')->nullable()->constrained('tipos_pago');
            $table->text('observacion')->nullable();
            $table->date('fecha');
            $table->time('hora');
            $table->foreignId('campus_id')->constrained('campus');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salidas');
    }
};
