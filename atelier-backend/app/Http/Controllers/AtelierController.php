<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Atelier;
use Illuminate\Http\JsonResponse;

class AtelierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ateliers = Atelier::with('formateur')->get();
        return response()->json($ateliers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'duree' => 'nullable|integer',
            'places' => 'nullable|integer',
            'formateur_id' => 'nullable|exists:formateurs,id',
        ]);

        $atelier = Atelier::create($data);

        return response()->json($atelier, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $atelier = Atelier::with(['formateur', 'inscriptions'])->findOrFail($id);
        return response()->json($atelier);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $atelier = Atelier::findOrFail($id);

        $data = $request->validate([
            'titre' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'duree' => 'nullable|integer',
            'places' => 'nullable|integer',
            'formateur_id' => 'nullable|exists:formateurs,id',
        ]);

        $atelier->update($data);

        return response()->json($atelier);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $atelier = Atelier::findOrFail($id);
        $atelier->delete();
        return response()->json(null, 204);
    }
}
