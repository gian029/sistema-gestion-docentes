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
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('codAlumno_fk', 10);
            $table->char('especialidad', 2);
            $table->string('apePaterno', 100);
            $table->string('apeMaterno', 100);
            $table->string('nombres', 100);
            $table->char('espAnterior', 2)->nullable();
            $table->integer('perIngreso')->nullable();
            $table->dateTime('fecIngreso')->nullable();
            $table->string('dni', 45)->nullable();
            $table->date('fecNacimiento')->nullable();
            $table->char('sexo', 1)->nullable();
            $table->string('telefono', 45)->nullable();
            $table->string('celular', 45)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('descripcion')->nullable();
            $table->dateTime('fecModificacion')->nullable();
            $table->string('usuSistema', 45);
            $table->timestamps();

            $table->unique('codAlumno_fk', 'uq_alumnos_cod_alumno');

            $table->foreign('codAlumno_fk')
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
        Schema::dropIfExists('alumnos');
    }
};
