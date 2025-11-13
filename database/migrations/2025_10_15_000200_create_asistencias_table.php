<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up(): void
	{
		Schema::create('asistencias', function (Blueprint $table) {
			$table->id();
			$table->foreignId('curso_id')->constrained('cursos')->cascadeOnDelete();
			$table->foreignId('alumno_id')->constrained('users')->cascadeOnDelete();
			$table->date('fecha');
			$table->enum('estado', ['presente', 'ausente', 'retardo'])->default('presente');
			$table->text('observaciones')->nullable();
			$table->foreignId('tomado_por_id')->nullable()->constrained('users');
			$table->boolean('status')->default(1);
			$table->foreignId('campus_id')->constrained('campus');
			$table->timestamps();
			$table->unique(['curso_id', 'alumno_id', 'fecha']);
			$table->index(['curso_id', 'fecha']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('asistencias');
	}
};


