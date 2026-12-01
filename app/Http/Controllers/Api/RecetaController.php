<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Receta;
use Illuminate\Http\Request;

class RecetaController extends Controller
{
    public function index()
    {
        return response()->json(Receta::with(['categoria', 'ingredientes'])->get(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'categoria_id' => 'required|integer|exists:categorias,id',
            'titulo' => 'required|string|max:150',
            'instrucciones' => 'required|string',
            'tiempo_preparacion_min' => 'nullable|integer|min:1',
        ]);

        $receta = Receta::create($validated);
        $receta->load(['categoria', 'ingredientes']);

        return response()->json($receta, 201);
    }

    public function show(string $id)
    {
        $receta = Receta::with(['categoria', 'ingredientes'])->find($id);

        if (!$receta) {
            return response()->json(['message' => 'Receta no encontrada'], 404);
        }

        return response()->json($receta, 200);
    }

    public function update(Request $request, string $id)
    {
        $receta = Receta::find($id);

        if (!$receta) {
            return response()->json(['message' => 'Receta no encontrada'], 404);
        }

        $validated = $request->validate([
            'categoria_id' => 'required|integer|exists:categorias,id',
            'titulo' => 'required|string|max:150',
            'instrucciones' => 'required|string',
            'tiempo_preparacion_min' => 'nullable|integer|min:1',
        ]);

        $receta->update($validated);
        $receta->load(['categoria', 'ingredientes']);

        return response()->json($receta, 200);
    }

    public function destroy(string $id)
    {
        $receta = Receta::find($id);

        if (!$receta) {
            return response()->json(['message' => 'Receta no encontrada'], 404);
        }

        $receta->delete();

        return response()->json(['message' => 'Receta eliminada correctamente'], 200);
    }
}