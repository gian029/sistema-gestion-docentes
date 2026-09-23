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
        Schema::table('alumnos', function (Blueprint $table) {
            $table->string('condicion', 1)->nullable()->after('nomAlumno');
            $table->string('email')->nullable()->after('condicion');
            $table->boolean('actFisica')->default(true)->after('estado');
            $table->boolean('actVirtual')->default(false)->after('actFisica');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropColumn(['condicion', 'email', 'actFisica', 'actVirtual']);
        });
    }
};
