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
        Schema::create('otros_cobros', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->decimal('cantidad', 8, 2);
            $table->enum('aplicacion', ['institucion', 'nivel', 'grupo', 'alumno']);
            $table->foreignId('nivel_id')->nullable()->constrained('niveles');
            $table->string('grado_grupo')->nullable();
            $table->foreignId('alumno_id')->nullable()->constrained('users');
            $table->foreignId('campus_id')->constrained('campus');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otros_cobros');
    }
};
