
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
        Schema::create('colegiaturas', function (Blueprint $table) {
            $table->id();
            $table->string('mes')->nullable();
            $table->foreignId('ciclo_escolar_id')->constrained('ciclos_escolares')->onDelete('cascade');
            $table->foreignId('nivel_id')->constrained('niveles')->onDelete('cascade');
            $table->decimal('cantidad', 8, 2);
            $table->date('fecha_cargo');
            $table->date('limite_pago')->nullable();
            $table->foreignId('campus_id')->constrained('campus')->onDelete('cascade');
            $table->boolean('pagado')->default(false);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colegiaturas');
    }
};
