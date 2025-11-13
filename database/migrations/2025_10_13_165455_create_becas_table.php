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
        Schema::create('becas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('users');
            $table->foreignId('concepto_becas_id')->constrained('conceptos_beca');
            $table->foreignId('ciclo_escolar_id')->constrained('ciclos_escolares');
            $table->foreignId('nivel_id')->constrained('niveles');
            $table->decimal('porcentaje', 5, 2);
            $table->text('comentario')->nullable();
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
        Schema::dropIfExists('becas');
    }
};
