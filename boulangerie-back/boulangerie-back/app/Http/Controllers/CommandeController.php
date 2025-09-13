<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
     // Lister toutes les commandes (pour l'admin)
    public function index()
    {
        // On charge les commandes avec les informations du client associé
        $commandes = Commande::with('user')->latest()->get();
        return response()->json($commandes);
    }

    public function getLivraisons()
{
    // On charge les commandes avec le statut 'en_livraison' et les infos du client
    $livraisons = Commande::with('user')
                          ->where('statut', 'en_livraison')
                          ->latest()
                          ->get();

    return response()->json($livraisons);
}
}

