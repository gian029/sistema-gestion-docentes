<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Solicitudes de justificación de inasistencia o tardanza enviadas por los
     * alumnos de una sesión. El docente de la sesión las aprueba o rechaza.
     * La clave única evita duplicados al reimportar el mismo archivo.
     */
    public function up(): void
    {
        Schema::create('solicitudes_asistencia_alumno', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_asistencia_fk');
            $table->string('codAlumno_fk', 10);
            $table->tinyInteger('tipo')->default(0);
            $table->string('motivo', 150);
            $table->text('descripcion')->nullable();
            $table->date('fecha_solicitud');
            $table->tinyInteger('estado')->default(0);
            $table->string('resuelto_por', 9)->nullable();
            $table->dateTime('fecha_resolucion')->nullable();
            $table->string('comentario_resolucion', 255)->nullable();
            $table->string('lote_importacion', 50)->nullable();
            $table->timestamps();

            $table->foreign('id_asistencia_fk')
                ->references('id')
                ->on('asistencia_docente')
                ->onDelete('cascade');

            $table->foreign('codAlumno_fk')
                ->references('codAlumno_fk')
                ->on('alumnos')
                ->onDelete('cascade');

            $table->foreign('resuelto_por')
                ->references('codAcceso')
                ->on('acceso')
                ->onDelete('set null');

            $table->unique(
                ['id_asistencia_fk', 'codAlumno_fk', 'tipo'],
                'uq_solicitud_alumno_sesion'
            );

            $table->index(['id_asistencia_fk', 'estado']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitudes_asistencia_alumno');
    }
};
