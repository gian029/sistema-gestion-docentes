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
        Schema::create('calendario_academico', function (Blueprint $table) {
            $table->id();
            $table->string('codPeriodo', 5);
            $table->string('nombre_semana')->nullable();
            $table->smallInteger('numero_semana');
            $table->date('finicio');
            $table->date('ffinal');
            $table->string('actividad')->nullable();
            $table->enum('tipo', ['L', 'P', 'F', 'S'])->default('L');
            $table->boolean('lectiva')->default(true);
            $table->timestamps();

            $table->foreign('codPeriodo')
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
        Schema::dropIfExists('calendario_academico');
    }
};
