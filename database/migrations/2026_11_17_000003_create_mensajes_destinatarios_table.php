<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mensajes_destinatarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mensaje_id')->constrained('mensajes')->cascadeOnDelete();
            $table->string('codDestinatario_fk', 9);
            $table->timestamp('leido_en')->nullable();
            $table->timestamp('borrado_en')->nullable();
            $table->timestamps();

            $table->foreign('codDestinatario_fk')
                ->references('codAcceso')
                ->on('acceso')
                ->cascadeOnDelete();

            $table->unique(['mensaje_id', 'codDestinatario_fk']);
            $table->index(['codDestinatario_fk', 'borrado_en', 'leido_en'], 'msg_dest_estado_idx');
        });

        DB::table('mensajes')->orderBy('id')->each(function (object $mensaje): void {
            DB::table('mensajes_destinatarios')->insert([
                'mensaje_id' => $mensaje->id,
                'codDestinatario_fk' => $mensaje->codDestinatario_fk,
                'leido_en' => $mensaje->leido_en,
                'created_at' => $mensaje->created_at,
                'updated_at' => $mensaje->updated_at,
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensajes_destinatarios');
    }
};
