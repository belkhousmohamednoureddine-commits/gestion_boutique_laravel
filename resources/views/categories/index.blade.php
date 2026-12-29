@extends('layouts.app')
@section('title', 'Catégories')

@section('content')
    <header class="entete">
        <div>
            <h1>Catégories</h1>
            <p>{{ $categories->count() }} catégorie(s)</p>
        </div>
    </header>

    <form action="{{ route('categories.store') }}" method="POST" class="bloc filtres">
        @csrf
        <input type="text" name="nom" class="form-control" placeholder="Nom de la catégorie" value="{{ old('nom') }}" required>
        <button class="btn btn-primary">Ajouter</button>
    </form>

    <div class="bloc table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th>Nom</th><th>Nombre de produits</th><th class="text-end">Action</th></tr>
            </thead>
            <tbody>
                @forelse ($categories as $categorie)
                    <tr>
                        <td><a href="{{ route('produits.index', ['categorie_id' => $categorie->id]) }}" class="nom">{{ $categorie->nom }}</a></td>
                        <td><span class="stock">{{ $categorie->produits_count }}</span></td>
                        <td class="text-end">
                            <form action="{{ route('categories.destroy', $categorie) }}" method="POST"
                                  onsubmit="return confirm('Supprimer cette catégorie ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="vide">Aucune catégorie.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
