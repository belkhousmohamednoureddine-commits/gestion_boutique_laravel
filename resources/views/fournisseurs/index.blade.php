@extends('layouts.app')
@section('title', 'Fournisseurs')

@section('content')
    <header class="entete">
        <div>
            <h1>Fournisseurs</h1>
            <p>{{ $fournisseurs->count() }} fournisseur(s)</p>
        </div>
    </header>

    <form action="{{ route('fournisseurs.store') }}" method="POST" class="bloc filtres">
        @csrf
        <input type="text" name="nom" class="form-control" placeholder="Nom" value="{{ old('nom') }}" required>
        <input type="text" name="ville" class="form-control" placeholder="Ville" value="{{ old('ville') }}" required>
        <button class="btn btn-primary">Ajouter</button>
    </form>

    <div class="bloc table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th>Nom</th><th>Ville</th><th>Produits associés</th></tr>
            </thead>
            <tbody>
                @forelse ($fournisseurs as $fournisseur)
                    <tr>
                        <td class="nom">{{ $fournisseur->nom }}</td>
                        <td>{{ $fournisseur->ville }}</td>
                        <td><span class="stock">{{ $fournisseur->produits_count }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="vide">Aucun fournisseur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
