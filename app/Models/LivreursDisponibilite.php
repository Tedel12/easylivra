<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LivreursDisponibilite extends Model
{
    protected $fillable = ['user_id', 'zone_couverture', 'disponibilite'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function affectations()
    {
        return $this->hasMany(Affectation::class);
    }
}
