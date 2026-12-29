@extends('layouts.app')
@section('title', 'Nouveau produit')

@section('content')
    <header class="entete"><h1>Nouveau produit</h1></header>

    <form action="{{ route('produits.store') }}" method="POST" class="bloc">
        @include('produits._form')
        <div class="mt-4">
            <button class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('produits.index') }}" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
@endsection
