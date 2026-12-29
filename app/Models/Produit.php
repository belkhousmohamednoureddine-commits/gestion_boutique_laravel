<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produit';

    protected $fillable = ['nom', 'reference', 'prix', 'stock', 'categorie_id'];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function garantie()
    {
        return $this->hasOne(Garantie::class);
    }

    public function fournisseurs()
    {
        return $this->belongsToMany(Fournisseur::class, 'fournisseur_produit')
                    ->withPivot('prix_achat')
                    ->withTimestamps();
    }
}
