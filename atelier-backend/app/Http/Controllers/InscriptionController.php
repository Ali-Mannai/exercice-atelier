<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscription;
use App\Models\Atelier;

class InscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inscriptions = Inscription::with('atelier')->get();
        return response()->json($inscriptions);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_nom' => 'required|string|max:255',
            'participant_email' => 'required|email',
            'atelier_id' => 'required|exists:ateliers,id',
        ]);

        // Optionally check capacity
        $atelier = Atelier::findOrFail($data['atelier_id']);

        $inscription = Inscription::create($data);

        return response()->json($inscription, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $inscription = Inscription::with('atelier')->findOrFail($id);
        return response()->json($inscription);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $inscription = Inscription::findOrFail($id);
        $data = $request->validate([
            'participant_nom' => 'sometimes|required|string|max:255',
            'participant_email' => 'sometimes|required|email',
            'atelier_id' => 'sometimes|required|exists:ateliers,id',
        ]);
        $inscription->update($data);
        return response()->json($inscription);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $inscription = Inscription::findOrFail($id);
        $inscription->delete();
        return response()->json(null, 204);
    }
}
