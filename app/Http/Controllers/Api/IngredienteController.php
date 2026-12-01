<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ingrediente;
use Illuminate\Http\Request;

class IngredienteController extends Controller
{
    public function index()
    {
        return response()->json(Ingrediente::with('receta')->get(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'receta_id' => 'required|integer|exists:recetas,id',
            'nombre' => 'required|string|max:120',
            'cantidad' => 'required|string|max:80',
        ]);

        $ingrediente = Ingrediente::create($validated);
        $ingrediente->load('receta');

        return response()->json($ingrediente, 201);
    }

    public function show(string $id)
    {
        $ingrediente = Ingrediente::with('receta')->find($id);

        if (!$ingrediente) {
            return response()->json(['message' => 'Ingrediente no encontrado'], 404);
        }

        return response()->json($ingrediente, 200);
    }

    public function update(Request $request, string $id)
    {
        $ingrediente = Ingrediente::find($id);

        if (!$ingrediente) {
            return response()->json(['message' => 'Ingrediente no encontrado'], 404);
        }

        $validated = $request->validate([
            'receta_id' => 'required|integer|exists:recetas,id',
            'nombre' => 'required|string|max:120',
            'cantidad' => 'required|string|max:80',
        ]);

        $ingrediente->update($validated);
        $ingrediente->load('receta');

        return response()->json($ingrediente, 200);
    }

    public function destroy(string $id)
    {
        $ingrediente = Ingrediente::find($id);

        if (!$ingrediente) {
            return response()->json(['message' => 'Ingrediente no encontrado'], 404);
        }

        $ingrediente->delete();

        return response()->json(['message' => 'Ingrediente eliminado correctamente'], 200);
    }
}