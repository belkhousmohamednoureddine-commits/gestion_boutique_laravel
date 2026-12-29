<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Boutique') · Boutique</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/boutique.css') }}">
</head>
<body>
    <aside class="menu">
        <a href="{{ route('produits.index') }}" class="logo">Boutique<span>.</span></a>
        <nav>
            <a href="{{ route('produits.index') }}" @class(['actif' => request()->routeIs('produits.*')])>Produits</a>
            <a href="{{ route('categories.index') }}" @class(['actif' => request()->routeIs('categories.*')])>Catégories</a>
            <a href="{{ route('fournisseurs.index') }}" @class(['actif' => request()->routeIs('fournisseurs.*')])>Fournisseurs</a>
        </nav>
        <p class="signature">Projet 4<br>Belkhous M. Noureddine</p>
    </aside>

    <main class="page">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $erreur)
                    <div>{{ $erreur }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
