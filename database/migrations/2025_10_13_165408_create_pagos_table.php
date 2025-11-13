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
        Schema::create('pagos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cobro_id')->constrained('cobros');
        $table->foreignId('user_id')->nullable()->constrained('users'); // quién registró el pago (contador/admin)
        $table->string('folio')->unique();
        $table->decimal('monto', 8, 2);
        $table->foreignId('caja_id')->nullable()->constrained('cajas')->onDelete('set null');
        $table->boolean('confirmado')->default(false);
        $table->foreignId('confirmado_por')->nullable()->constrained('users');
        $table->timestamp('fecha_confirmacion')->nullable();
        $table->date('fecha_pago');
        $table->string('metodo_pago')->nullable();
        $table->foreignId('campus_id')->constrained('campus');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
