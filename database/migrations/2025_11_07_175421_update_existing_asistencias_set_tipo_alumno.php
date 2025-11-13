<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Actualizar todas las asistencias existentes para que tengan tipo 'alumno'
        // Esto solo se ejecutará si hay registros sin tipo definido
        DB::statement("UPDATE asistencias SET tipo = 'alumno' WHERE tipo IS NULL OR tipo = ''");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No hay nada que revertir, los datos se mantienen
    }
};
