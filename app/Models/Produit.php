<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produit';

    protected $fillable = ['nom', 'reference', 'prix', 'stock', 'categorie_id'];

    // produit تابع لـ categorie وحدة
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    // produit عندو garantie وحدة على الأكثر
    public function garantie()
    {
        return $this->hasOne(Garantie::class);
    }

    // produit عندو بزاف fournisseurs
    public function fournisseurs()
    {
        return $this->belongsToMany(Fournisseur::class, 'fournisseur_produit')
                    ->withPivot('prix_achat')
                    ->withTimestamps();
    }
}