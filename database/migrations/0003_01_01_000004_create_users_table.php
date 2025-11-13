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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('lastname', 255);
            $table->unsignedTinyInteger('age');
            $table->char('gender', 1);
            $table->string('email', 255)->unique();
            $table->string('matricula', 20)->unique()->nullable();
            $table->foreignId('campus_id')->constrained('campus');
            $table->foreignId('carrera_id')->nullable()->constrained('carreras');
            $table->string('curp', 18)->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->timestamp('password_changed_at')->nullable();
            $table->foreignId('password_set_by_admin_id')->nullable()->constrained('users');
            $table->unsignedBigInteger('rols_id')->nullable();
            $table->rememberToken();
            $table->boolean('status')->default(1);
            $table->timestamps();

            $table->foreign('rols_id')->references('id')->on('rols')->onDelete('cascade');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
