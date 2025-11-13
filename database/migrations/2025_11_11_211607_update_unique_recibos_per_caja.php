<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recibos', function (Blueprint $table) {
            // 🔸 Elimina la restricción UNIQUE global existente
            $table->dropUnique('recibos_numero_recibo_unique');

            // 🔸 Crea una restricción UNIQUE combinada (numero_recibo + caja_id)
            $table->unique(['numero_recibo', 'caja_id'], 'recibos_numero_caja_unique');
        });
    }

    public function down(): void
    {
        Schema::table('recibos', function (Blueprint $table) {
            // Revertir cambios: quitar la combinada y volver a la original
            $table->dropUnique('recibos_numero_caja_unique');
            $table->unique('numero_recibo', 'recibos_numero_recibo_unique');
        });
    }
};

