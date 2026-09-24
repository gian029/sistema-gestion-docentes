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
        Schema::create('domicilios', function (Blueprint $table) {
            $table->id();
            $table->string('codDocente_fk', 10);
            $table->smallInteger('orden')->default(1);
            $table->string('pais', 30)->nullable();
            $table->string('dirExtranjera')->nullable();
            $table->string('departamento', 50)->nullable();
            $table->string('provincia', 50)->nullable();
            $table->string('distrito', 50)->nullable();
            $table->string('tipoVia', 2)->nullable();
            $table->string('nombreVia')->nullable();
            $table->string('tipo', 1)->nullable();
            $table->string('numeroInmueble')->nullable();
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
        Schema::dropIfExists('domicilios');
    }
};
