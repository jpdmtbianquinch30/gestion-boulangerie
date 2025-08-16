<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livraison extends Model
{
    protected $table = 'livraisons';

    protected $fillable = [
        'statut', // ex: en_cours, livree, annulee
        'adresse_livraison', // adresse complète
        'date_livraison_prevue', // date et heure estimée
        'date_livraison_effective', // date et heure réelle
    ];
 protected $dates = [
        'date_livraison_prevue', 'date_livraison_effective',
    ];
    /**
     * Relation avec la commande.
     */
    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

}
