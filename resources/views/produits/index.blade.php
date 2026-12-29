@extends('layouts.app')
@section('title', 'Produits')

@section('content')
    <header class="entete">
        <div>
            <h1>Produits</h1>
            <p>{{ $produits->total() }} produit(s) trouvé(s)</p>
        </div>
        <a href="{{ route('produits.create') }}" class="btn btn-primary">+ Nouveau produit</a>
    </header>

    <form method="GET" action="{{ route('produits.index') }}" class="bloc filtres">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Rechercher par nom…">
        <select name="categorie_id" class="form-select">
            <option value="">Toutes les catégories</option>
            @foreach ($categories as $categorie)
                <option value="{{ $categorie->id }}" @selected(request('categorie_id') == $categorie->id)>{{ $categorie->nom }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Filtrer</button>
        <a href="{{ route('produits.index') }}" class="btn btn-outline-secondary">Effacer</a>
    </form>

    <div class="bloc table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th class="text-end">Prix (DA)</th>
                    <th>Stock</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produits as $produit)
                    <tr>
                        <td>
                            <a href="{{ route('produits.show', $produit) }}" class="nom">{{ $produit->nom }}</a>
                            <small>{{ $produit->reference }}</small>
                        </td>
                        <td><span class="etiquette">{{ $produit->categorie->nom }}</span></td>
                        <td class="text-end nombre">{{ number_format($produit->prix, 2, ',', ' ') }}</td>
                        <td>
                            <span @class(['stock', 'faible' => $produit->stock <= 5])>{{ $produit->stock }}</span>
                        </td>
                        <td>
                            <div class="actions">
                            <a href="{{ route('produits.show', $produit) }}" class="btn btn-sm btn-outline-secondary">Voir</a>
                            <a href="{{ route('produits.edit', $produit) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                            <form action="{{ route('produits.destroy', $produit) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce produit ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="vide">Aucun produit trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $produits->links() }}
@endsection
