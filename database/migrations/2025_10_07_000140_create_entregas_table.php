<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entregas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tarea_id')->constrained('tareas')->cascadeOnDelete();
            $table->foreignId('alumno_id')->constrained('users');
            $table->text('descripcion')->nullable();
            $table->string('archivo_path')->nullable();
            $table->string('enlace')->nullable();
            $table->timestamp('entregado_en')->nullable();
            $table->unsignedInteger('calificacion')->nullable();
            $table->text('retroalimentacion')->nullable();
            $table->foreignId('calificado_por_id')->nullable()->constrained('users');
            $table->boolean('status')->default(1);
            $table->timestamps();
            $table->unique(['tarea_id', 'alumno_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entregas');
    }
};


