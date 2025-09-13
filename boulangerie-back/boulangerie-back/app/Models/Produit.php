<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produit extends Model
{
    use HasFactory;

      protected $fillable = [
        'nom',
        'description',
        'prix',
        'stock',
        'est_pack',
        'photo',
        'allergenes',
        'categorie_id',
      ];

      protected $casts = [
         'est_pack' => 'boolean',
        'allergenes' => 'array'
    ];
    

    /**
     * Définit la relation : un produit appartient à une catégorie.
     */
     public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function commandes()
    {
        return $this->belongsToMany(Commande::class, 'commande_produit')
                    ->withPivot('quantite', 'prix')
                    ->withTimestamps();
    }

    public function produitsContenus()
    {
        return $this->belongsToMany(Produit::class, 'pack_produit', 'pack_id', 'produit_id')
                    ->withPivot('quantite');
    }
}




