<?php

namespace App\Http\Controllers;

use App\Models\Livraison;
use Illuminate\Http\Request;

class LivraisonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $livraisons = Livraison::with(['commande', 'livreur'])->get();
        return response()->json($livraisons);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'commande_id' => 'required|exists:commandes,id',
            'livreur_id' => 'required|exists:users,id',
            'date_livraison' => 'required|date',
            'statut' => 'required|string|max:255',
        ]);

        $livraison = Livraison::create($validated);

        return response()->json($livraison, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Livraison $livraison)
    {
        $livraison->load(['commande', 'livreur']);
        return response()->json($livraison);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Livraison $livraison)
    {
        $validated = $request->validate([
            'commande_id' => 'sometimes|required|exists:commandes,id',
            'livreur_id' => 'sometimes|required|exists:users,id',
            'date_livraison' => 'sometimes|required|date',
            'statut' => 'sometimes|required|string|max:255',
        ]);

        $livraison->update($validated);

        return response()->json($livraison);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Livraison $livraison)
    {
        $livraison->delete();
        return response()->json(null, 204);
    }
}
