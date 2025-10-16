<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solde extends Model
{
    protected $fillable = ['user_id', 'montant', 'type', 'statut', 'compte_momo', 'date_transaction'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
