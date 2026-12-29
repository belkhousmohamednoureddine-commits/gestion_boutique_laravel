<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FournisseurController extends Controller
{
    public function index()
    {
        $fournisseurs = Fournisseur::withCount('produits')->orderBy('nom')->get();

        return view('fournisseurs.index', compact('fournisseurs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
        ]);

        Fournisseur::create($data);

        return back()->with('success', 'Fournisseur ajouté.');
    }

    // associer un fournisseur à un produit avec le prix d'achat
    public function associer(Request $request, Produit $produit)
    {
        $data = $request->validate([
            'fournisseur_id' => [
                'required',
                'exists:fournisseur,id',
                // la même association ne doit pas exister deux fois
                Rule::unique('fournisseur_produit', 'fournisseur_id')->where('produit_id', $produit->id),
            ],
            'prix_achat' => 'required|numeric|gt:0|max:999999999',
        ]);

        $produit->fournisseurs()->attach($data['fournisseur_id'], ['prix_achat' => $data['prix_achat']]);

        return redirect()->route('produits.show', $produit)->with('success', 'Fournisseur associé.');
    }

    public function retirer(Produit $produit, Fournisseur $fournisseur)
    {
        $produit->fournisseurs()->detach($fournisseur->id);

        return redirect()->route('produits.show', $produit)->with('success', 'Association retirée.');
    }
}
