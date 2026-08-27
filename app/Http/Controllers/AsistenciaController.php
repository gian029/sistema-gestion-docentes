<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AsistenciaController extends Controller
{
    public function index(): View
    {
        return view('asistencia.docente');
    }
}
