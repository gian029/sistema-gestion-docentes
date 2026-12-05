<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mensajes internos entre cuentas de acceso.
     *
     * Cada mensaje tiene un remitente y un destinatario. El campo leido_en
     * se llena cuando el destinatario abre el mensaje por primera vez.
     */
    public function up(): void
    {
        Schema::create('mensajes', function (Blueprint $table) {
            $table->id();
            $table->string('codRemitente_fk', 9);
            $table->string('codDestinatario_fk', 9);
            $table->string('asunto', 150);
            $table->text('cuerpo');
            $table->timestamp('leido_en')->nullable();
            $table->timestamps();

            $table->foreign('codRemitente_fk')
                ->references('codAcceso')
                ->on('acceso')
                ->cascadeOnDelete();

            $table->foreign('codDestinatario_fk')
                ->references('codAcceso')
                ->on('acceso')
                ->cascadeOnDelete();

            $table->index(['codDestinatario_fk', 'leido_en']);
            $table->index(['codRemitente_fk', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mensajes');
    }
};
