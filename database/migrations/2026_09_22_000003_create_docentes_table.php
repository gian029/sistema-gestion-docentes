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
            $table->string('codDocente_fk', 9);
            $table->string('codUni', 20)->nullable();
            $table->string('depAcademico')->nullable();
            $table->string('dedicacion')->nullable();
            $table->string('condicion')->nullable();
            $table->string('nomDoc')->nullable();
            $table->string('email')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();

            $table->foreign('codDocente_fk')
                ->references('codAcceso')
                ->on('acceso_oeraae')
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
