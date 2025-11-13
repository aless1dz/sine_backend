<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('colegiaturas', function (Blueprint $table) {
            $table->unsignedInteger('alumnos_con_cargo')->default(0)->after('cantidad');
            $table->unsignedInteger('alumnos_sin_cargo')->default(0)->after('alumnos_con_cargo');
            $table->timestamp('ultimo_cargo')->nullable()->after('alumnos_sin_cargo');
        });
    }

    public function down(): void
    {
        Schema::table('colegiaturas', function (Blueprint $table) {
            $table->dropColumn(['alumnos_con_cargo', 'alumnos_sin_cargo', 'ultimo_cargo']);
        });
    }
};
