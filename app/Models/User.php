<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class User extends Model
{

    use HasApiTokens, Notifiable;
    protected $fillable = ['type', 'nom', 'prenom', 'telephone', 'email', 'mot_de_passe', 'code_verification_sms', 'verifie_sms', 'statut', 'api_token'];

    public function identite()
    {
        return $this->hasOne(Identite::class);
    }

    public function produits()
    {
        return $this->hasMany(Produit::class);
    }

    public function livreursDisponibilite()
    {
        return $this->hasMany(LivreursDisponibilite::class);
    }

    public function affectations()
    {
        return $this->hasMany(Affectation::class, 'livreur_id');
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }

    public function soldes()
    {
        return $this->hasMany(Solde::class);
    }

    public function generateToken()
    {
        $this->api_token = Str::random(60);
        $this->save();
        return $this->api_token;
    }
}
