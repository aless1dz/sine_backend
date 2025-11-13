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
        Schema::table('asistencias', function (Blueprint $table) {
            // Eliminar el unique constraint actual
            $table->dropUnique(['curso_id', 'alumno_id', 'fecha']);
        });
        
        // Hacer cambios que requieren recrear la tabla
        Schema::table('asistencias', function (Blueprint $table) {
            // Hacer alumno_id nullable
            $table->foreignId('alumno_id')->nullable()->change();
            
            // Agregar campo tipo para distinguir entre alumno y profesor
            $table->enum('tipo', ['alumno', 'profesor'])->default('alumno')->after('curso_id');
            
            // Agregar profesor_id
            $table->foreignId('profesor_id')->nullable()->after('alumno_id')->constrained('users')->cascadeOnDelete();
        });
        
        // Agregar índices después de los cambios
        Schema::table('asistencias', function (Blueprint $table) {
            // Agregar índice para búsquedas por curso, tipo y fecha
            $table->index(['curso_id', 'tipo', 'fecha']);
            // Agregar índice para profesor_id
            $table->index(['curso_id', 'profesor_id', 'fecha']);
            // Agregar índice compuesto para alumnos
            $table->index(['curso_id', 'alumno_id', 'fecha', 'tipo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asistencias', function (Blueprint $table) {
            // Eliminar índices
            $table->dropIndex(['curso_id', 'tipo', 'fecha']);
            $table->dropIndex(['curso_id', 'profesor_id', 'fecha']);
            $table->dropIndex(['curso_id', 'alumno_id', 'fecha', 'tipo']);
            
            // Eliminar campos agregados
            $table->dropColumn(['tipo', 'profesor_id']);
            
            // Restaurar alumno_id como no nullable
            $table->foreignId('alumno_id')->nullable(false)->change();
            
            // Restaurar el unique constraint original
            $table->unique(['curso_id', 'alumno_id', 'fecha']);
        });
    }
};
