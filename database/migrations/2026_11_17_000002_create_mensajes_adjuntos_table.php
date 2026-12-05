<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Archivos adjuntos de un mensaje.
     *
     * La ruta apunta al disco local (storage/app/private/mensajes). El nombre original
     * se conserva solo para mostrarlo y para la descarga.
     */
    public function up(): void
    {
        Schema::create('mensajes_adjuntos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mensaje_id')->constrained('mensajes')->cascadeOnDelete();
            $table->string('nombre_original');
            $table->string('ruta');
            $table->unsignedInteger('peso');
            $table->string('tipo', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mensajes_adjuntos');
    }
};
