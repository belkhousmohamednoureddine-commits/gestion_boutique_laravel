@extends('layouts.app')
@section('title', 'Modifier un produit')

@section('content')
    <header class="entete"><h1>Modifier : {{ $produit->nom }}</h1></header>

    <form action="{{ route('produits.update', $produit) }}" method="POST" class="bloc">
        @method('PUT')
        @include('produits._form')
        <div class="mt-4">
            <button class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('produits.show', $produit) }}" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
@endsection
