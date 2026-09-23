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
        Schema::create('fechas_asistencia', function (Blueprint $table) {
            $table->id();
            $table->string('periodo', 5);
            $table->date('fechInicioAsistencia');
            $table->date('fechFinalAsistencia');
            $table->boolean('periodoActual')->default(false);
            $table->timestamps();

            $table->foreign('periodo')
                ->references('codPeriodo')
                ->on('semestres')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fechas_asistencia');
    }
};
