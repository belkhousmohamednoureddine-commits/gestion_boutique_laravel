@extends('layouts.app')
@section('title', $produit->nom)

@section('content')
    <header class="entete">
        <div>
            <h1>{{ $produit->nom }}</h1>
            <p>{{ $produit->reference }}</p>
        </div>
        <div class="actions">
            <a href="{{ route('produits.index') }}" class="btn btn-outline-secondary">Retour</a>
            <a href="{{ route('produits.edit', $produit) }}" class="btn btn-primary">Modifier</a>
            <form action="{{ route('produits.destroy', $produit) }}" method="POST"
                  onsubmit="return confirm('Supprimer ce produit ?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger">Supprimer</button>
            </form>
        </div>
    </header>

    <div class="chiffres">
        <div><small>Prix de vente</small><strong>{{ number_format($produit->prix, 2, ',', ' ') }} DA</strong></div>
        <div><small>Stock</small><strong>{{ $produit->stock }}</strong></div>
        <div><small>Catégorie</small><strong>{{ $produit->categorie->nom }}</strong></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <section class="bloc h-100">
                <h2>Garantie</h2>
                @unless ($produit->garantie)
                    <p class="vide">Ce produit n'a pas encore de garantie.</p>
                @endunless

                <form action="{{ route('garantie.save', $produit) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label class="form-label" for="duree_mois">Durée (mois)</label>
                    <input type="number" id="duree_mois" name="duree_mois" min="1" max="240" class="form-control mb-3"
                           value="{{ old('duree_mois', $produit->garantie?->duree_mois) }}" required>
                    <label class="form-label" for="conditions">Conditions</label>
                    <textarea id="conditions" name="conditions" rows="3" class="form-control mb-3" required>{{ old('conditions', $produit->garantie?->conditions) }}</textarea>
                    <button class="btn btn-primary">{{ $produit->garantie ? 'Modifier' : 'Ajouter' }} la garantie</button>
                </form>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="bloc h-100">
                <h2>Fournisseurs</h2>

                <table class="table align-middle">
                    <thead>
                        <tr><th>Fournisseur</th><th class="text-end">Prix d'achat (DA)</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse ($produit->fournisseurs as $fournisseur)
                            <tr>
                                <td><span class="nom">{{ $fournisseur->nom }}</span><small>{{ $fournisseur->ville }}</small></td>
                                <td class="text-end nombre">{{ number_format($fournisseur->pivot->prix_achat, 2, ',', ' ') }}</td>
                                <td class="text-end">
                                    <form action="{{ route('produits.retirer', [$produit, $fournisseur]) }}" method="POST"
                                          onsubmit="return confirm('Retirer ce fournisseur ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Retirer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="vide">Aucun fournisseur associé.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($disponibles->isNotEmpty())
                    <form action="{{ route('produits.associer', $produit) }}" method="POST" class="filtres">
                        @csrf
                        <select name="fournisseur_id" class="form-select" required aria-label="Fournisseur">
                            <option value="">Choisir un fournisseur…</option>
                            @foreach ($disponibles as $fournisseur)
                                <option value="{{ $fournisseur->id }}" @selected(old('fournisseur_id') == $fournisseur->id)>{{ $fournisseur->nom }}</option>
                            @endforeach
                        </select>
                        <input type="number" name="prix_achat" step="0.01" min="0.01" class="form-control"
                               placeholder="Prix d'achat" value="{{ old('prix_achat') }}" required>
                        <button class="btn btn-primary">Associer</button>
                    </form>
                @else
                    <p class="vide">Aucun autre fournisseur disponible.</p>
                @endif
            </section>
        </div>
    </div>
@endsection
