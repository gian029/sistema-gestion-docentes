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
        Schema::create('plan_estudios', function (Blueprint $table) {
            $table->string('codCurso')->primary();
            $table->string('nomCurso');
            $table->string('especialidad')->nullable();
            $table->string('sisEvaluacion', 1)->default('N');
            $table->smallInteger('horTeoria')->default(0);
            $table->smallInteger('horPractica')->default(0);
            $table->smallInteger('horLaboratorio')->default(0);
            $table->decimal('creditos', 3, 1)->default(0);
            $table->string('preRequisitos')->nullable();
            $table->smallInteger('ciclo')->nullable();
            $table->string('verCurricular', 5)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_estudios');
    }
};
