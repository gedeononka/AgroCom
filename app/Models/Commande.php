<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_prix',
        'statut', // en_cours, terminee, annulee
    ];

    // Commande appartient à un acheteur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Commande contient plusieurs produits
    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'commande_produit')
                    ->withPivot('quantite', 'prix_unitaire', 'total')
                    ->withTimestamps();
    }
}
