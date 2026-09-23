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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('codUsuario_fk', 9);
            $table->string('apePaterno')->nullable();
            $table->string('apeMaterno')->nullable();
            $table->string('nomUsuario')->nullable();
            $table->string('email')->nullable();
            $table->string('dni', 8)->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();

            $table->foreign('codUsuario_fk')
                ->references('codAcceso')
                ->on('acceso_oeraae')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
