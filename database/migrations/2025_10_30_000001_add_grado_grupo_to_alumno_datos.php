<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumno_datos', function (Blueprint $table) {
            $table->string('grado')->nullable()->after('curso_id');
            $table->string('grupo')->nullable()->after('grado');
            $table->string('grado_grupo')->nullable()->after('grupo');
            $table->index(['grado_grupo']);
        });
    }

    public function down(): void
    {
        Schema::table('alumno_datos', function (Blueprint $table) {
            $table->dropIndex(['grado_grupo']);
            $table->dropColumn(['grado','grupo','grado_grupo']);
        });
    }
};


