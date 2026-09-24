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
        Schema::create('familiares', function (Blueprint $table) {
            $table->id();
            $table->string('codDocente_fk', 10);
            $table->string('nombre');
            $table->string('parentesco', 20);
            $table->date('fechaNacimiento')->nullable();
            $table->char('estadoCivil', 1)->nullable();
            $table->string('nivelEstudios', 20)->nullable();
            $table->string('ocupacion', 30)->nullable();
            $table->char('depende', 1)->nullable();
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
        Schema::dropIfExists('familiares');
    }
};
