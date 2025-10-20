<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formateur;

class FormateurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $formateurs = Formateur::with('ateliers')->get();
        return response()->json($formateurs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'nullable|email|unique:formateurs,email',
        ]);

        $formateur = Formateur::create($data);
        return response()->json($formateur, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $formateur = Formateur::with('ateliers')->findOrFail($id);
        return response()->json($formateur);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $formateur = Formateur::findOrFail($id);
        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'email' => 'nullable|email|unique:formateurs,email,' . $id,
        ]);
        $formateur->update($data);
        return response()->json($formateur);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $formateur = Formateur::findOrFail($id);
        $formateur->delete();
        return response()->json(null, 204);
    }
}
