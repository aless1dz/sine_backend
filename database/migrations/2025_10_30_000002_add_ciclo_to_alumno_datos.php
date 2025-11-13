<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumno_datos', function (Blueprint $table) {
            $table->foreignId('ciclo_escolar_id')->nullable()->after('nivel_id')->constrained('ciclos_escolares')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('alumno_datos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ciclo_escolar_id');
        });
    }
};


