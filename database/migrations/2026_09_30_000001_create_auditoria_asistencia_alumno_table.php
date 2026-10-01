<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bitácora de cambios de la asistencia de alumnos por sesión.
     * Cada cambio guarda el campo alterado, el valor anterior y el nuevo,
     * más el docente responsable y el momento del cambio.
     */
    public function up(): void
    {
        Schema::create('auditoria_asistencia_alumno', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_asistencia_fk');
            $table->string('codAlumno_fk', 10);
            $table->string('campo', 20);
            $table->boolean('valor_anterior')->nullable();
            $table->boolean('valor_nuevo')->nullable();
            $table->string('codDocente_fk', 9);
            $table->timestamps();

            $table->foreign('id_asistencia_fk')
                ->references('id')
                ->on('asistencia_docente')
                ->onDelete('cascade');

            $table->foreign('codAlumno_fk')
                ->references('codAlumno_fk')
                ->on('alumnos')
                ->onDelete('cascade');

            $table->foreign('codDocente_fk')
                ->references('codAcceso')
                ->on('acceso')
                ->onDelete('cascade');

            $table->index(['id_asistencia_fk', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auditoria_asistencia_alumno');
    }
};
