<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Docente;
use App\Models\Horario;
use App\Models\Matricula;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HorarioController extends Controller
{
    public function index(): View
    {
        return view('horario.docente');
    }

    public function horarios(Request $request): JsonResponse
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return response()->json([]);
        }

        $query = Horario::where('docente', trim($docente->apePaterno.' '.$docente->apeMaterno.', '.$docente->nombres));

        if ($request && $request->filled('semestre')) {
            $query->where('semestre', $request->integer('semestre'));
        }

        if ($request && $request->filled('codCurso')) {
            $query->where('codCurso', $request->string('codCurso'));
        }

        return response()->json($query->orderBy('semestre')->orderBy('dia')->orderBy('hora')->get());
    }

    public function alumnos(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'semestre' => ['required', 'integer'],
            'codCurso' => ['required', 'string'],
            'secCurso' => ['required', 'string'],
        ]);

        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        // Los horarios almacenan el número sin el prefijo del código de
        // acceso (D00000001 -> 1). Usar substr coincide con los seeders y
        // evita mezclar caracteres de prefijos distintos en la autorización.
        $codigoAcceso = (string) $docente->codDocente_fk;
        $numeroAcceso = strlen($codigoAcceso) > 1 ? substr($codigoAcceso, 1) : '';

        if (! ctype_digit($numeroAcceso)) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $codDocente = (int) $numeroAcceso;

        $horario = Horario::where('semestre', $validated['semestre'])
            ->where('codCurso', $validated['codCurso'])
            ->where('secCurso', $validated['secCurso'])
            ->where('codDocente', $codDocente)
            ->first();

        // Sin esta comprobación cualquier docente podía pedir alumnos de una
        // sección ajena cambiando los parámetros de la URL (IDOR).
        if (! $horario) {
            return response()->json(['message' => 'No tienes acceso a los alumnos de esta sección.'], 403);
        }

        $matriculas = Matricula::where('semestre', $validated['semestre'])
            ->where('codCurso', $validated['codCurso'])
            ->where('secCurso', $validated['secCurso'])
            ->pluck('codAlumno_fk');

        $alumnos = Alumno::with('datos')
            ->whereIn('codAlumno_fk', $matriculas)
            ->orderBy('apePaterno')
            ->orderBy('apeMaterno')
            ->get()
            ->map(fn (Alumno $a) => [
                'cod' => $a->codAlumno_fk,
                'apellidos' => trim($a->apePaterno.' '.$a->apeMaterno),
                'nombres' => $a->nombres,
                'condicion' => $a->datos?->condicion,
                'especialidad' => $a->especialidad,
                'email' => $a->email,
            ]);

        return response()->json([
            'codCurso' => $validated['codCurso'],
            'secCurso' => $validated['secCurso'],
            'codAula' => $horario->codAula,
            'semestre' => $validated['semestre'],
            'alumnos' => $alumnos,
        ]);
    }

    private function docenteAutenticado(): ?Docente
    {
        $user = auth()->user();

        if (! $user) {
            return null;
        }

        return Docente::with('datos')->where('codDocente_fk', $user->codAcceso)
            ->first();
    }
}
