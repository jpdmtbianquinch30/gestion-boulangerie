<?php

namespace App\Http\Controllers;

use App\Models\DetailCommande;
use Illuminate\Http\Request;

class DetailCommandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $details = DetailCommande::with(['commande', 'produit'])->get();
        return response()->json($details);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'commande_id' => 'required|exists:commandes,id',
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        $detailCommande = DetailCommande::create($validated);

        return response()->json($detailCommande, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(DetailCommande $detailCommande)
    {
        $detailCommande->load(['commande', 'produit']);
        return response()->json($detailCommande);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DetailCommande $detailCommande)
    {
        $validated = $request->validate([
            'commande_id' => 'sometimes|required|exists:commandes,id',
            'produit_id' => 'sometimes|required|exists:produits,id',
            'quantite' => 'sometimes|required|integer|min:1',
            'prix_unitaire' => 'sometimes|required|numeric|min:0',
        ]);

        $detailCommande->update($validated);

        return response()->json($detailCommande);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DetailCommande $detailCommande)
    {
        $detailCommande->delete();
        return response()->json(null, 204);
    }
}
