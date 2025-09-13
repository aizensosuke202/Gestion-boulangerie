<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;
use App\Http\Controllers\Controller;

class CategorieController extends Controller
{
    public function index()
    {
        // Renvoie toutes les catégories de la base de données au format JSON
        return Categorie::all();
    }
}



