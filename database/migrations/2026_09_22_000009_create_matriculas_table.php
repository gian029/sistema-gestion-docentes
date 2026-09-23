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
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->string('codAlumno_fk', 9);
            $table->string('codCurso');
            $table->string('secCurso');
            $table->dateTime('fecIngreso');
            $table->string('semestre', 5);
            $table->timestamps();

            $table->foreign('codAlumno_fk')
                ->references('codAcceso')
                ->on('acceso_oeraae')
                ->onDelete('cascade');

            $table->foreign('codCurso')
                ->references('codCurso')
                ->on('plan_estudios')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
