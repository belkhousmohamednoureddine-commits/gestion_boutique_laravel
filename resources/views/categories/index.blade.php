@extends('layouts.app')

@section('content')
    <h1 class="mb-3">Catégories</h1>

    <form action="{{ route('categories.store') }}" method="POST" class="d-flex gap-2 mb-4">
        @csrf
        <input type="text" name="nom" class="form-control" placeholder="Nom de la catégorie" required>
        <button class="btn btn-primary">Ajouter</button>
    </form>

    <table class="table table-striped">
        <tr>
            <th>Nom</th>
            <th>Nombre de produits</th>
            <th>Action</th>
        </tr>
        @foreach ($categories as $categorie)
            <tr>
                <td>{{ $categorie->nom }}</td>
                <td>{{ $categorie->produits_count }}</td>
                <td>
                    <form action="{{ route('categories.destroy', $categorie) }}" method="POST"
                          onsubmit="return confirm('Supprimer cette catégorie ?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection