<?php

namespace App\Http\Controllers;

use App\Models\Asignatura;
use Illuminate\Http\Request;

class AsignaturaController extends Controller
{
    /**
     * Crear uno o más registros utilizando Eloquent
     */
    public function crear(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nivel' => 'required|string|max:255'
        ]);

        $asignatura = Asignatura::create([
            'nombre' => $request->nombre,
            'nivel' => $request->nivel
        ]);

        return response()->json([
            'message' => 'Asignatura creada exitosamente',
            'data' => $asignatura
        ], 201);
    }

    /**
     * Listar todos los registros en formato JSON
     */
    public function listar()
    {
        $asignaturas = Asignatura::all();
        
        return response()->json($asignaturas);
    }
}