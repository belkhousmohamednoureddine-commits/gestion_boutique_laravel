<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class GarantieController extends Controller
{
    // ajoute la garantie ou la modifie si elle existe déjà
    public function save(Request $request, Produit $produit)
    {
        $data = $request->validate([
            'duree_mois' => 'required|integer|min:1|max:240',
            'conditions' => 'required|string|max:2000',
        ]);

        $produit->garantie()->updateOrCreate([], $data);

        return redirect()->route('produits.show', $produit)->with('success', 'Garantie enregistrée.');
    }
}
