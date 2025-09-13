<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\UserController;

// --- ROUTES PUBLIQUES ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
 Route::get('products', [ProduitController::class, 'index']);
    Route::get('products/{product}', [ProduitController::class, 'show']);

// --- ROUTES PROTÉGÉES (Nécessitent d'être connecté) ---
Route::middleware('auth:sanctum')->group(function () {
    
    // Déconnexion et infos utilisateur
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

   
    // Seul un admin peut créer, modifier, supprimer
    Route::post('products', [ProduitController::class, 'store'])->middleware('role:admin');
    Route::put('products/{product}', [ProduitController::class, 'update'])->middleware('role:admin');
    Route::delete('products/{product}', [ProduitController::class, 'destroy'])->middleware('role:admin');
    // Note: Pour l'upload de fichier, POST est parfois utilisé pour l'update.
    // On ajoute une route POST pour l'update pour être compatible avec les FormData.
    Route::post('products/{product}', [ProduitController::class, 'update'])->middleware('role:admin');


    // --- GESTION DES CATÉGORIES ---
    // Tout le monde peut voir la liste
    Route::get('categories', [CategorieController::class, 'index']);
    // Seul un admin peut gérer le reste
    Route::post('categories', [CategorieController::class, 'store'])->middleware('role:admin');
    Route::put('categories/{category}', [CategorieController::class, 'update'])->middleware('role:admin');
    Route::delete('categories/{category}', [CategorieController::class, 'destroy'])->middleware('role:admin');


    // --- GESTION DES UTILISATEURS (ADMIN SEULEMENT) ---
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::apiResource('users', UserController::class);
        Route::apiResource('commandes', CommandeController::class);
        Route::apiResource('promotions', PromotionController::class);
    });
 // --- GESTION DES EMPLOYES
Route::prefix('employee')->middleware(['auth:sanctum', 'role:employe'])->group(function () {
    // ... (routes existantes)

    // --- AJOUTER CETTE ROUTE ---
    // Renvoie uniquement les commandes avec le statut 'en_livraison'
    Route::get('/livraisons', [CommandeController::class, 'getLivraisons']);
});
 Route::get('/employee/dashboard-data', function () {
        return response()->json([
            'message' => 'Bienvenue sur votre tableau de bord, employé !',
            'commandes_a_preparer' => 5, // Donnée factice pour l'instant
            'livraisons_en_cours' => 2,   // Donnée factice
        ]);
    })->middleware('role:employe'); // On protège la route pour le rôle 'employe'


});
