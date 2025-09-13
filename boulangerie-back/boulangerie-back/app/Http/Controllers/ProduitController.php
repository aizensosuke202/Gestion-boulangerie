<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Promotion; 
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    public function index()
    {
        // 1. On récupère les produits comme vous le faisiez, en incluant latest()
    $produits = Produit::with('categorie')->latest()->get();
    
    // 2. On récupère la date et l'heure actuelles
    $now = Carbon::now();

    // 3. On récupère TOUTES les promotions qui sont valides en ce moment
    $promotionsActives = Promotion::where('active', true)
        ->where('date_debut', '<=', $now)
        ->where('date_fin', '>=', $now)
        ->get();

    // 4. On prépare les promotions pour un accès plus rapide (optimisation)
    $promosParCategorie = $promotionsActives->whereNotNull('categorie_id')->keyBy('categorie_id');
    $promosParProduit = $promotionsActives->whereNotNull('produit_id')->keyBy('produit_id');

    // 5. On parcourt chaque produit pour calculer son prix final
    foreach ($produits as $produit) {
        // Par défaut, le prix final est le prix normal
        $produit->prix_final = $produit->prix;
        $produit->promotion_appliquee = null;

        // On regarde d'abord s'il y a une promotion spécifique au produit (plus prioritaire)
        if (isset($promosParProduit[$produit->id])) {
            $promo = $promosParProduit[$produit->id];
            $produit->prix_final = $produit->prix * (1 - $promo->reduction_pourcentage / 100);
            $produit->promotion_appliquee = $promo->nom;
        } 
        // Sinon, on regarde s'il y a une promotion sur sa catégorie
        else if ($produit->categorie_id && isset($promosParCategorie[$produit->categorie_id])) {
            $promo = $promosParCategorie[$produit->categorie_id];
            $produit->prix_final = $produit->prix * (1 - $promo->reduction_pourcentage / 100);
            $produit->promotion_appliquee = $promo->nom;
        }
    }

    // 6. On renvoie la liste des produits, triée par date et enrichie avec les prix finaux
    return response()->json($produits);
    }



    public function store(Request $request)
    {
        $request->validate([
             'nom' => 'required|string|max:255',
             'description' => 'nullable|string',
             'prix' => 'required|numeric|min:0',
             'stock' => 'required|integer|min:0',
             'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
             'allergenes' => 'nullable|string',
             'categorie_id' => 'required|exists:categories,id',
             'est_pack' => 'required|boolean', // On attend de savoir si c'est un pack
        // 'produits_contenus' est un tableau d'objets [{id: 1, quantite: 2}, ...]
        'produits_contenus' => 'nullable|array', 
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('produits', 'public');
            $data['photo'] = $path;
        }

        $produit = Produit::create($data);

        // Si c'est un pack et qu'on a fourni des produits à inclure...
    if ($request['est_pack'] && !empty($request['produits_contenus'])) {
        $produitsDuPack = [];
        foreach ($request['produits_contenus'] as $p) {
            // On prépare le tableau pour la synchronisation
            $produitsDuPack[$p['id']] = ['quantite' => $p['quantite']];
        }
        // On attache les produits au pack via la table pivot
        $produit->produitsContenus()->sync($produitsDuPack);
    }
       return response()->json($produit->load('produitsContenus'), 201);
    }



    public function show(Produit $produit)
    {
        // Renvoie un produit spécifique avec sa catégorie
        return $produit->load('categorie');

        // Si le produit est un pack, on charge aussi les produits qu'il contient
    if ($produit->est_pack) {
        $produit->load('produitsContenus');
    }
    return $produit;
    }

    public function update(Request $request, Produit $produit)
    {
         $request->validate([
            'nom' => 'required|string|max:255',
             'description' => 'nullable|string',
             'prix' => 'required|numeric|min:0',
             'stock' => 'required|integer|min:0',
             'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
             'allergenes' => 'nullable|string',
             'categorie_id' => 'required|exists:categories,id',
              'est_pack' => 'required|boolean',
        'produits_contenus' => 'nullable|array',
         ]);

          $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('produits', 'public');
            $data['photo'] = $path;
        }

          $produit->update($data);

           if ($request['est_pack']) {
        $produitsDuPack = [];
        // Si on a fourni une liste de produits...
        if (!empty($request['produits_contenus'])) {
            foreach ($request['produits_contenus'] as $p) {
                // On vérifie que les données nécessaires sont présentes
                if (isset($p['id']) && isset($p['quantite'])) {
                    $produitsDuPack[$p['id']] = ['quantite' => $p['quantite']];
                }
            }
        }
        // sync() est magique : il ajoute les nouveaux, met à jour les existants, et supprime les anciens.
        // Si $produitsDuPack est un tableau vide, il détachera tous les produits du pack.
        $produit->produitsContenus()->sync($produitsDuPack);
    } 
    // Si ce n'est PLUS un pack, on s'assure de détacher tous les produits liés.
    else {
        $produit->produitsContenus()->detach();
    }
         return response()->json($produit->load('produitsContenus'));
    }


     public function destroy(Produit $produit)
    {
         $produit->delete();
         return response()->json(['message' => 'Produit supprimé']);
    }
}



