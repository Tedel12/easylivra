<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = ['user_id', 'produit_id', 'quantite', 'adresse_livraison', 'statut', 'montant_total', 'date_commande', 'date_livraison'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }

    public function affectation()
    {
        return $this->hasOne(Affectation::class);
    }
}
