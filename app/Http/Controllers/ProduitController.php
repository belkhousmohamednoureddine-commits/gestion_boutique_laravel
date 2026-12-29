<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Fournisseur;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProduitController extends Controller
{
    // liste paginée + recherche par nom + filtre par catégorie
    public function index(Request $request)
    {
        $produits = Produit::with('categorie')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('nom', 'like', '%' . $request->q . '%');
            })
            ->when($request->filled('categorie_id'), function ($query) use ($request) {
                $query->where('categorie_id', $request->categorie_id);
            })
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        $categories = Categorie::orderBy('nom')->get();

        return view('produits.index', compact('produits', 'categories'));
    }

    public function create()
    {
        $produit = new Produit();
        $categories = Categorie::orderBy('nom')->get();

        return view('produits.create', compact('produit', 'categories'));
    }

    public function store(Request $request)
    {
        $produit = Produit::create($this->valider($request));

        return redirect()->route('produits.show', $produit)->with('success', 'Produit ajouté.');
    }

    public function show(Produit $produit)
    {
        $produit->load('categorie', 'garantie', 'fournisseurs');

        // les fournisseurs qui ne sont pas encore associés à ce produit
        $disponibles = Fournisseur::whereNotIn('id', $produit->fournisseurs->pluck('id'))
            ->orderBy('nom')
            ->get();

        return view('produits.show', compact('produit', 'disponibles'));
    }

    public function edit(Produit $produit)
    {
        $categories = Categorie::orderBy('nom')->get();

        return view('produits.edit', compact('produit', 'categories'));
    }

    public function update(Request $request, Produit $produit)
    {
        $produit->update($this->valider($request, $produit));

        return redirect()->route('produits.show', $produit)->with('success', 'Produit modifié.');
    }

    public function destroy(Produit $produit)
    {
        // la garantie et les associations sont supprimées par cascadeOnDelete
        $produit->delete();

        return redirect()->route('produits.index')->with('success', 'Produit supprimé.');
    }

    // les mêmes règles pour l'ajout et la modification
    private function valider(Request $request, ?Produit $produit = null): array
    {
        return $request->validate([
            'nom' => 'required|string|max:255',
            'reference' => ['required', 'string', 'max:255', Rule::unique('produit', 'reference')->ignore($produit)],
            'prix' => 'required|numeric|gt:0|max:999999999',
            'stock' => 'required|integer|min:0|max:1000000',
            'categorie_id' => 'required|exists:categorie,id',
        ]);
    }
}
