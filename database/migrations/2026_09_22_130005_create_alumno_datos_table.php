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
        Schema::create('alumno_datos', function (Blueprint $table) {
            $table->id();
            $table->string('codAlumno_fk', 10);
            $table->string('condicion', 1)->nullable();
            $table->boolean('actFisica')->default(true);
            $table->boolean('actVirtual')->default(false);
            $table->timestamps();

            $table->unique('codAlumno_fk', 'uq_alumno_datos_cod_alumno');

            $table->foreign('codAlumno_fk')
                ->references('codAlumno_fk')
                ->on('alumnos')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumno_datos');
    }
};
