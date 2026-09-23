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
        Schema::create('aulas', function (Blueprint $table) {
            $table->string('codAula')->primary();
            $table->string('nombre')->nullable();
            $table->smallInteger('capAul')->nullable();
            $table->string('tipSilla')->nullable();
            $table->string('tipEntrada')->nullable();
            $table->boolean('proyector')->default(false);
            $table->smallInteger('pcAlumno')->nullable();
            $table->smallInteger('pcDocente')->nullable();
            $table->boolean('esVirtual')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aulas');
    }
};
