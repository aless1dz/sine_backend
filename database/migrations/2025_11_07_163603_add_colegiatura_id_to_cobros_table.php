<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('cobros', function (Blueprint $table) {
        $table->unsignedBigInteger('colegiatura_id')->nullable()->after('id');
        $table->foreign('colegiatura_id')->references('id')->on('colegiaturas')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('cobros', function (Blueprint $table) {
        $table->dropForeign(['colegiatura_id']);
        $table->dropColumn('colegiatura_id');
    });
}

};
