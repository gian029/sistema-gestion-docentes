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
        Schema::table('docentes', function (Blueprint $table) {
            $table->string('dni', 8)->nullable()->after('codUni');
            $table->char('sexo', 1)->nullable()->after('dni');
            $table->date('fechaNacimiento')->nullable()->after('sexo');
            $table->string('telefonoFijo')->nullable()->after('fechaNacimiento');
            $table->string('celular', 9)->nullable()->after('telefonoFijo');
            $table->string('ruc', 11)->nullable()->after('celular');
            $table->string('libMilitar')->nullable()->after('ruc');
            $table->string('brevete')->nullable()->after('libMilitar');
            $table->string('categoria')->nullable()->after('brevete');
            $table->char('tieneVehiculo', 1)->default('N')->after('categoria');
            $table->json('vehiculo')->nullable()->after('tieneVehiculo');
            $table->char('estadoCivil', 1)->nullable()->after('vehiculo');
            $table->date('fechaMatrimonio')->nullable()->after('estadoCivil');
            $table->string('grupoSanguineo')->nullable()->after('fechaMatrimonio');
            $table->json('lugarNacimiento')->nullable()->after('grupoSanguineo');
        });

        Schema::table('docentes', function (Blueprint $table) {
            $table->unique('codDocente_fk', 'uq_docentes_cod_docente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('docentes', function (Blueprint $table) {
            $table->dropUnique('uq_docentes_cod_docente');
            $table->dropColumn([
                'dni', 'sexo', 'fechaNacimiento', 'telefonoFijo', 'celular', 'ruc',
                'libMilitar', 'brevete', 'categoria', 'tieneVehiculo', 'vehiculo',
                'estadoCivil', 'fechaMatrimonio', 'grupoSanguineo', 'lugarNacimiento',
            ]);
        });
    }
};
