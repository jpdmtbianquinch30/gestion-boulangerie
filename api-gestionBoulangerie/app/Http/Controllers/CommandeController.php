<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $commandes = Commande::with(['client', 'produits'])->get();
        return response()->json($commandes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:users,id',
            'produits' => 'required|array',
            'produits.*.id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
            'total' => 'required|numeric|min:0',
        ]);

        $commande = Commande::create($validated);

        return response()->json($commande, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Commande $commande)
    {
        $commande->load(['client', 'produits']);
        return response()->json($commande);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Commande $commande)
    {
        $validated = $request->validate([
            'client_id' => 'sometimes|required|exists:users,id',
            'produits' => 'sometimes|required|array',
            'produits.*.id' => 'sometimes|required|exists:produits,id',
            'produits.*.quantite' => 'sometimes|required|integer|min:1',
            'total' => 'sometimes|required|numeric|min:0',
        ]);

        $commande->update($validated);

        return response()->json($commande);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Commande $commande)
    {
        $commande->delete();
        return response()->json(null, 204);
    }
}
