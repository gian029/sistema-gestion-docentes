<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class InformacionController extends Controller
{
    public function index(): View
    {
        return view('informacion.docente');
    }
}
