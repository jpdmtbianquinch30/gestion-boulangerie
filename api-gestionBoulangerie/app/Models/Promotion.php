<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $table = 'promotions';

    protected $fillable = [
        'nom', // Nom de la promotion
        'description', // Description de la promotion
        'reduction_pourcent', // Pourcentage de réduction (ex: 15.00 pour 15%)
        'date_debut', // Date et heure de début de la promotion
        'date_fin', // Date et heure de fin de la promotion
    ];

    protected $dates = [
       'actif' => 'boolean', 'date_debut', 'date_fin',
    ];

    /**
     * Relation avec les produits.
     */
    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'produit_promotion');
    }
}
