<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Crea la ficha en 'docentes' para las cuentas de docente que se crearon
     * solo en 'acceso' (versiones anteriores del panel de administración no
     * insertaban la ficha, así que esos docentes no aparecían en los módulos).
     */
    public function up(): void
    {
        $cuentas = DB::table('acceso')
            ->where('rol', 'D')
            ->whereNotExists(function ($consulta) {
                $consulta->select(DB::raw(1))
                    ->from('docentes')
                    ->whereColumn('docentes.codDocente_fk', 'acceso.codAcceso');
            })
            ->get(['codAcceso', 'name', 'email']);

        foreach ($cuentas as $cuenta) {
            [$apePaterno, $apeMaterno, $nombres] = $this->partirNombre((string) ($cuenta->name ?? $cuenta->codAcceso));

            DB::table('docentes')->insert([
                'codDocente_fk' => $cuenta->codAcceso,
                'apePaterno' => $apePaterno,
                'apeMaterno' => $apeMaterno,
                'nombres' => $nombres,
                'email' => $cuenta->email,
                'estado' => '1',
                'fecModificacion' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * No se eliminan fichas en la reversión: podrían contener datos que el
     * docente ya completó después de la reparación.
     */
    public function down(): void
    {
        //
    }

    /**
     * Separa el nombre completo en apellidos y nombres, igual que el panel.
     *
     * @return array{0: string, 1: string, 2: string}
     */
    private function partirNombre(string $nombre): array
    {
        $nombre = trim((string) preg_replace('/\s+/', ' ', $nombre));

        if (str_contains($nombre, ',')) {
            [$apellidos, $nombres] = array_map('trim', explode(',', $nombre, 2));
        } else {
            $apellidos = $nombre;
            $nombres = '';
        }

        $partes = preg_split('/\s+/', $apellidos, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $apePaterno = $partes[0] ?? $nombre;
        $apeMaterno = $partes[1] ?? $apePaterno;

        if ($nombres === '') {
            $nombres = count($partes) > 2
                ? implode(' ', array_slice($partes, 2))
                : $nombre;
        }

        return [$apePaterno, $apeMaterno, $nombres];
    }
};
