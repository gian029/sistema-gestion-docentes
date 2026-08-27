<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HorarioController extends Controller
{
    public function index(): View
    {
        return view('horario.docente');
    }
}
