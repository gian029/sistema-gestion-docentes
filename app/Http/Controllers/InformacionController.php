<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFamiliarRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class InformacionController extends Controller
{
    public function index(): View
    {
        return view('informacion.docente');
    }

    public function storeFamiliar(StoreFamiliarRequest $request): JsonResponse
    {
        $datos = $request->validated();

        return response()->json([
            'message' => 'Datos del familiar validados correctamente.',
            'data' => $datos,
        ], 201);
    }
}
