<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'rut' => 'required|string|max:12|unique:pacientes,rut',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        $paciente = Paciente::create($validatedData);

        return response()->json(
            [
                'ok' => true,
                'message' => 'Paciente guardado exitosamente',
                'data' => $paciente
            ], 201);
    }
}
