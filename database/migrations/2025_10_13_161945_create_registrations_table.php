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
       Schema::create('registrations', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->foreignId('nivel_id')->constrained('niveles');
        $table->foreignId('ciclo_id')->constrained('ciclos_escolares');
        $table->decimal('cantidad', 8, 2);
        $table->date('limite_pago')->nullable();
        $table->date('ultimo_cargo')->nullable();
        $table->integer('alumnos_sin_cargo')->default(0);
        $table->integer('alumnos_con_cargo')->default(0);
        $table->date('ultimo_pago')->nullable();
        $table->foreignId ('campus_id')->constrained('campus');
        $table->boolean('activo')->default(true);
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
