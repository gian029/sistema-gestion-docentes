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
        Schema::create('asistencia_docente', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idHorario_fk');
            $table->string('codDocente_fk', 9);
            $table->string('codAcceso_fk', 9)->nullable();
            $table->time('horEntrada')->nullable();
            $table->time('horSalida')->nullable();
            $table->smallInteger('minTardanza')->default(0);
            $table->smallInteger('minTardanza_original')->default(0);
            $table->date('fechaMarcado')->nullable();
            $table->dateTime('fechRegistro')->nullable();
            $table->tinyInteger('estado')->default(0);
            $table->tinyInteger('estado_original')->nullable();
            $table->unsignedBigInteger('codRecuperacion')->nullable();
            $table->unsignedBigInteger('semana_id')->nullable();
            $table->tinyInteger('estado_acta')->default(0);
            $table->boolean('es_virtual')->default(false);
            $table->enum('turno', ['M', 'T'])->nullable();
            $table->timestamps();

            $table->foreign('idHorario_fk')
                ->references('id')
                ->on('horarios')
                ->onDelete('cascade');

            $table->foreign('codDocente_fk')
                ->references('codAcceso')
                ->on('acceso_oeraae')
                ->onDelete('cascade');

            $table->foreign('semana_id')
                ->references('id')
                ->on('calendario_academico')
                ->onDelete('set null');

            $table->foreign('codRecuperacion')
                ->references('id')
                ->on('asistencia_docente')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencia_docente');
    }
};
