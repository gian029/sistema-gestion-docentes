<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class HorarioController extends Controller
{
    public function index(): View
    {
        return view('horario.docente');
    }

    public function horarios(): JsonResponse
    {
        $horarios = Horario::all();

        return response()->json($horarios);
    }
}
