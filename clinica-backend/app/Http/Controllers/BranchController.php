<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'branches' => Branch::query()->orderBy('name')->get(['id', 'name', 'address', 'phone']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:branches,name',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
        ], [
            'name.required' => 'Ingresa el nombre de la sucursal.',
            'name.unique' => 'Ya existe una sucursal con ese nombre.',
            'address.required' => 'Ingresa la dirección de la sucursal.',
            'phone.required' => 'Ingresa el teléfono de la sucursal.',
        ]);

        $branch = Branch::create($validatedData);

        return response()->json([
            'branch' => $branch->only(['id', 'name', 'address', 'phone']),
        ], 201);
    }
}
