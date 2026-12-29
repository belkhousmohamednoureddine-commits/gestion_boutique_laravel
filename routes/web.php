<?php

use App\Http\Controllers\CategorieController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/categories');

Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');
Route::delete('/categories/{categorie}', [CategorieController::class, 'destroy'])->name('categories.destroy');