<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'reduction_pourcentage',
        'produit_id',
        'categorie_id',
        'date_debut',
        'date_fin',
        'active',
    ];

    // Pour que Laravel traite les dates correctement
    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
    ];

    // Relations (optionnel mais propre)
    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }
}




