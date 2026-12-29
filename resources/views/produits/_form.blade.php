@csrf

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label" for="nom">Nom</label>
        <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom', $produit->nom) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="reference">Référence</label>
        <input type="text" id="reference" name="reference" class="form-control" value="{{ old('reference', $produit->reference) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="prix">Prix (DA)</label>
        <input type="number" id="prix" name="prix" step="0.01" min="0.01" class="form-control" value="{{ old('prix', $produit->prix) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="stock">Stock</label>
        <input type="number" id="stock" name="stock" min="0" class="form-control" value="{{ old('stock', $produit->stock) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="categorie_id">Catégorie</label>
        <select id="categorie_id" name="categorie_id" class="form-select" required>
            <option value="">Choisir…</option>
            @foreach ($categories as $categorie)
                <option value="{{ $categorie->id }}" @selected(old('categorie_id', $produit->categorie_id) == $categorie->id)>{{ $categorie->nom }}</option>
            @endforeach
        </select>
    </div>
</div>
