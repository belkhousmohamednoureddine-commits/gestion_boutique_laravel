<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Garantie extends Model
{
    protected $table = 'garantie';

    protected $fillable = ['duree_mois', 'conditions', 'produit_id'];

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
