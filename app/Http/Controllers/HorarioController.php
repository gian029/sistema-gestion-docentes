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

    public function horarios(?Request $request = null): JsonResponse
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

        $horario = Horario::where('semestre', $validated['semestre'])
            ->where('codCurso', $validated['codCurso'])
            ->where('secCurso', $validated['secCurso'])
            ->first();

        return response()->json([
            'codCurso' => $validated['codCurso'],
            'secCurso' => $validated['secCurso'],
            'codAula' => $horario?->codAula,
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
