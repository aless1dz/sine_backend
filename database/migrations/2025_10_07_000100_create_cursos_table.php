<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('codigo', 12)->unique();
            $table->string('seccion')->nullable();
            $table->foreignId('propietario_id')->constrained('users');
            $table->foreignId('profesor_id')->constrained('users');
            $table->foreignId('ciclo_escolar_id')->constrained('ciclos_escolares');
            $table->foreignId('catalogo_curso_id')->constrained('catalogos_cursos');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};


