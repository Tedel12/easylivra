<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Identite extends Model
{
    protected $fillable = ['user_id', 'piece_identite', 'photo_live', 'valide'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
