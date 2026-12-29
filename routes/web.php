<?php

use App\Http\Controllers\CategorieController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\GarantieController;
use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/produits');

// produits : les 7 routes du CRUD
Route::resource('produits', ProduitController::class);

// catégories
Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');
Route::delete('/categories/{categorie}', [CategorieController::class, 'destroy'])->name('categories.destroy');

// garantie (depuis le détail du produit)
Route::put('/produits/{produit}/garantie', [GarantieController::class, 'save'])->name('garantie.save');

// fournisseurs et associations
Route::get('/fournisseurs', [FournisseurController::class, 'index'])->name('fournisseurs.index');
Route::post('/fournisseurs', [FournisseurController::class, 'store'])->name('fournisseurs.store');
Route::post('/produits/{produit}/fournisseurs', [FournisseurController::class, 'associer'])->name('produits.associer');
Route::delete('/produits/{produit}/fournisseurs/{fournisseur}', [FournisseurController::class, 'retirer'])->name('produits.retirer');
