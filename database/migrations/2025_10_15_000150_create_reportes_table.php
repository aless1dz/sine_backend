<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up(): void
	{
		Schema::create('reportes', function (Blueprint $table) {
			$table->id();
			$table->foreignId('alumno_id')->constrained('users');
			$table->string('titulo');
			$table->string('tipo', 50);
			$table->text('descripcion')->nullable();
			$table->timestamp('fecha')->nullable();
			$table->foreignId('creado_por_id')->constrained('users');
			$table->string('estado', 20)->default('abierto');
			$table->boolean('status')->default(1);
			$table->foreignId('campus_id')->constrained('campus');
			$table->timestamps();

			$table->index(['alumno_id']);
			$table->index(['creado_por_id']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('reportes');
	}
};


