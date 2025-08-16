<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produit extends Model
{
   use HasFactory;

    protected $table = 'produits';

    protected $fillable = [
        'categorie_id',
        'nom',
        'description',
        'prix',
        'stock',
        'photo',
        'allergenes',
    ];

    protected $casts = [
        'allergenes' => 'array', // cast json en tableau PHP
    ];

    // Relation avec catégorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }
    // Relation avec les détails de commande
    public function detailCommandes()
    {
        return $this->hasMany(DetailCommande::class);
    }

}
