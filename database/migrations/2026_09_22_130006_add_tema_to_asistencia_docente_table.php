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
        Schema::table('asistencia_docente', function (Blueprint $table) {
            $table->string('tema')->nullable()->after('fechRegistro');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asistencia_docente', function (Blueprint $table) {
            $table->dropColumn('tema');
        });
    }
};
