<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    // Lister toutes les promotions
    public function index()
    {
        // On charge les promotions avec les produits/catégories associés
        return Promotion::with(['produit', 'categorie'])->latest()->get();
    }

     // Créer une nouvelle promotion
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'reduction_pourcentage' => 'required|numeric|min:0|max:100',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'produit_id' => 'nullable|exists:produits,id',
            'categorie_id' => 'nullable|exists:categories,id',
        ]);

        // Logique pour s'assurer qu'on ne lie pas à un produit ET une catégorie en même temps
        if ($request->produit_id && $request->categorie_id) {
            return response()->json(['message' => 'Une promotion ne peut pas être liée à la fois à un produit et à une catégorie.'], 422);
        }

        $promotion = Promotion::create($validatedData);

        return response()->json($promotion, 201);
    }


public function update(Request $request, Promotion $promotion)
{
    $validatedData = $request->validate([
        'nom' => 'required|string|max:255',
        'reduction_pourcentage' => 'required|numeric|min:0|max:100',
        'date_debut' => 'required|date',
        'date_fin' => 'required|date|after_or_equal:date_debut',
        'produit_id' => 'nullable|exists:produits,id',
        'categorie_id' => 'nullable|exists:categories,id',
        'active' => 'sometimes|boolean', // Le champ 'active' est optionnel
    ]);

    if ($request->produit_id && $request->categorie_id) {
        return response()->json(['message' => 'Une promotion ne peut pas être liée à la fois à un produit et à une catégorie.'], 422);
    }

    // Si l'un des champs est null dans la requête, on s'assure de le mettre à null dans la BDD
    $validatedData['produit_id'] = $request->produit_id ?? null;
    $validatedData['categorie_id'] = $request->categorie_id ?? null;

    $promotion->update($validatedData);

    return response()->json($promotion);
}

public function show(Promotion $promotion)
{
    // On charge la promotion avec ses relations pour être sûr
    return $promotion->load(['produit', 'categorie']);
}

    public function destroy(Promotion $promotion)
{
    $promotion->delete();
   return response()->json(['message' => 'Produit supprimé']);
}


}



