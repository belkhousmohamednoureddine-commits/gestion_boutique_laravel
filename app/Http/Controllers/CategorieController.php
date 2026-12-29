<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    // liste des catégories avec le nombre de produits
    public function index()
    {
        $categories = Categorie::withCount('produits')->orderBy('nom')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255|unique:categorie,nom',
        ]);

        Categorie::create($data);

        return back()->with('success', 'Catégorie ajoutée.');
    }

    public function destroy(Categorie $categorie)
    {
        // on ne supprime pas une catégorie qui contient des produits
        if ($categorie->produits()->exists()) {
            return back()->with('error', 'Impossible : cette catégorie contient des produits.');
        }

        $categorie->delete();

        return back()->with('success', 'Catégorie supprimée.');
    }
}
