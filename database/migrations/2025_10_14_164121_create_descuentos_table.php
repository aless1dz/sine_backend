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
        Schema::create('descuentos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('alumno_id')->constrained('users');
        $table->foreignId('nivel_id')->constrained('niveles');
        $table->string('grado_grupo')->nullable();
        $table->foreignId('ciclo_escolar_id')->constrained('ciclos_escolares');
        $table->enum('tipo', ['porcentaje', 'cantidad']);
        $table->decimal('valor', 8, 2);
        $table->foreignId('motivo_descuento_id')->nullable()->constrained('motivos_descuento');
        $table->foreignId('campus_id')->constrained('campus');
        $table->boolean('activa')->default(true);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('descuentos');
    }
};
