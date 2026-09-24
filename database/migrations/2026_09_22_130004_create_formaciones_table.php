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
        Schema::create('formaciones', function (Blueprint $table) {
            $table->id();
            $table->string('codDocente_fk', 10);
            $table->string('tipo', 20);
            $table->string('pais', 30)->nullable();
            $table->string('universidad')->nullable();
            $table->string('especialidad')->nullable();
            $table->date('fechaInicio')->nullable();
            $table->date('fechaFinal')->nullable();
            $table->string('grado', 30)->nullable();
            $table->string('documento')->nullable();
            $table->string('observacion')->nullable();
            $table->timestamps();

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
        Schema::dropIfExists('formaciones');
    }
};
