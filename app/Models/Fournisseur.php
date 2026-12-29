<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $table = 'fournisseur';

    protected $fillable = ['nom', 'ville'];

    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'fournisseur_produit')
                    ->withPivot('prix_achat')
                    ->withTimestamps();
    }
}
