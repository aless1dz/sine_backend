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
            Schema::table('recibos_inscripciones', function (Blueprint $table) {
                // The error message shows the constraint name is 'recibos_inscripciones_registration_id_foreign'
                $table->dropForeign('recibos_inscripciones_registration_id_foreign');
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::table('recibos_inscripciones', function (Blueprint $table) {
                $table->foreign('registration_id')->references('id')->on('cargos');
            });
        }
    };
