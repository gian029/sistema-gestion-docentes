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
        Schema::create('docente_datos', function (Blueprint $table) {
            $table->id();
            $table->string('codDocente_fk', 10);
            $table->string('dni', 8)->nullable();
            $table->char('sexo', 1)->nullable();
            $table->date('fechaNacimiento')->nullable();
            $table->string('telefonoFijo')->nullable();
            $table->string('celular', 9)->nullable();
            $table->string('ruc', 11)->nullable();
            $table->string('libMilitar')->nullable();
            $table->string('brevete')->nullable();
            $table->string('categoria')->nullable();
            $table->char('tieneVehiculo', 1)->default('N');
            $table->json('vehiculo')->nullable();
            $table->char('estadoCivil', 1)->nullable();
            $table->date('fechaMatrimonio')->nullable();
            $table->string('grupoSanguineo')->nullable();
            $table->json('lugarNacimiento')->nullable();
            $table->timestamps();

            $table->unique('codDocente_fk', 'uq_docente_datos_cod_docente');

            $table->foreign('codDocente_fk')
                ->references('codDocente_fk')
                ->on('docentes')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('docente_datos');
    }
};
