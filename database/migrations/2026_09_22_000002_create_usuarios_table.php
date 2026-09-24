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
            $table->string('codUsuario_fk', 10);
            $table->string('apePaterno', 100);
            $table->string('apeMaterno', 100);
            $table->string('nombres', 100);
            $table->string('cargo', 45)->nullable();
            $table->string('area', 45)->nullable();
            $table->integer('perIngreso')->nullable();
            $table->date('fecNacimiento')->nullable();
            $table->char('sexo', 1)->nullable();
            $table->string('telefono', 45)->nullable();
            $table->string('celular', 45)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->string('email', 45)->nullable();
            $table->text('descripcion')->nullable();
            $table->char('estado', 1)->nullable();
            $table->dateTime('fecModificacion')->nullable();
            $table->timestamps();

            $table->foreign('codUsuario_fk')
                ->references('codAcceso')
                ->on('acceso')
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
