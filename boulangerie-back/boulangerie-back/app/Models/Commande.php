<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total',
        'statut',
        'statut_paiement',
        'mode_paiement',
    ];

    // Une commande appartient à un utilisateur (client)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Une commande a plusieurs produits (via la table pivot)
    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'commande_produit')
                    ->withPivot('quantite', 'prix') // Pour récupérer aussi la quantité et le prix
                    ->withTimestamps();
    }

}
