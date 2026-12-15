<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'rut' => 'required|string|max:12',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'telefono' => 'nullable|string|max:15',
            'sucursal' => 'required|string|max:100',
            'box' => 'required|string|max:50',
            'profesional' => 'required|string|max:100',
            'procedimiento' => 'required|string|max:100',
            'duracion' => 'required|integer|min:1',
            'fecha' => 'required|date',
            'hora' => 'required|string',
            'valor_tratamiento' => 'required|integer|min:0',
        ]);

        $cita = Cita::create($validatedData);

        return response()->json([
            'ok' => true,
            'message' => 'Cita creada exitosamente',
            'appointment' => $cita,
            'data' => $cita,
        ], 201);
    }
}
