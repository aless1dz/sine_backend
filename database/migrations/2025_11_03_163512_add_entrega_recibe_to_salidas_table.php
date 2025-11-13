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
        Schema::table('salidas', function (Blueprint $table) {
            $table->foreignId('entrega_id')->nullable()->constrained('users')->after('corte_caja_id');
            $table->foreignId('recibe_id')->nullable()->constrained('users')->after('entrega_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salidas', function (Blueprint $table) {
            $table->dropForeign(['entrega_id']);
            $table->dropForeign(['recibe_id']);
            $table->dropColumn(['entrega_id', 'recibe_id']);
        });
    }
};
