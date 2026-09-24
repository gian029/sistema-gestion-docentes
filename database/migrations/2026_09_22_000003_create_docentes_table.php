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
        Schema::create('docentes', function (Blueprint $table) {
            $table->id();
            $table->string('codDocente_fk', 10);
            $table->char('codUni', 9)->nullable();
            $table->string('apePaterno', 100);
            $table->string('apeMaterno', 100);
            $table->string('nombres', 100);
            $table->string('depAcademico', 5)->nullable();
            $table->string('telefono', 50)->nullable();
            $table->string('celular', 50)->nullable();
            $table->string('email', 225)->nullable();
            $table->string('dedicacion', 10)->nullable();
            $table->date('fecNacimiento')->nullable();
            $table->char('sexo', 1)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->text('observacion')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('condicion', 100)->nullable();
            $table->char('estado', 1)->nullable()->default('1');
            $table->dateTime('fecModificacion')->nullable();
            $table->timestamps();

            $table->unique('codDocente_fk', 'uq_docentes_cod_docente');

            $table->foreign('codDocente_fk')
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
        Schema::dropIfExists('docentes');
    }
};
