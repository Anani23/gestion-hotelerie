<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gestion Hôtel') — Hôtel Golfe Lomé</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app-shell">
        <header class="topnav">
            <div class="brand">
                <span class="brand-dot"></span>
                <span class="brand-name">Hôtel Golfe Lomé</span>
            </div>
            @php
                $role = auth()->user()->role;
                $peutReception = in_array($role, ['admin', 'gerant', 'receptionniste']);
                $peutRestaurant = in_array($role, ['admin', 'gerant', 'serveur']);
                $peutGestion = in_array($role, ['admin', 'gerant']);
                $estAdmin = $role === 'admin';
            @endphp
            <nav class="topnav-links">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Tableau de bord</a>
                @if ($peutReception)
                    <a href="{{ route('reservations.index') }}" class="nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}">Réservations</a>
                    <a href="{{ route('chambres.index') }}" class="nav-link {{ request()->routeIs('chambres.*') ? 'active' : '' }}">Chambres</a>
                    <a href="{{ route('clients.index') }}" class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">Clients</a>
                    <a href="{{ route('factures.index') }}" class="nav-link {{ request()->routeIs('factures.*') ? 'active' : '' }}">Facturation</a>
                @endif
                @if ($peutRestaurant)
                    <a href="{{ route('commandes.index') }}" class="nav-link {{ request()->routeIs('commandes.*') ? 'active' : '' }}">Commandes</a>
                    <a href="{{ route('livraisons.index') }}" class="nav-link {{ request()->routeIs('livraisons.*') ? 'active' : '' }}">Livraisons</a>
                    <a href="{{ route('plats.index') }}" class="nav-link {{ request()->routeIs('plats.*') ? 'active' : '' }}">Menu</a>
                    <a href="{{ route('tables-restaurant.index') }}" class="nav-link {{ request()->routeIs('tables-restaurant.*') ? 'active' : '' }}">Tables restaurant</a>
                @endif
                @if ($peutGestion)
                    <a href="{{ route('stocks.index') }}" class="nav-link {{ request()->routeIs('stocks.*') ? 'active' : '' }}">Stocks</a>
                    <a href="{{ route('employes.index') }}" class="nav-link {{ request()->routeIs('employes.*') ? 'active' : '' }}">Personnel</a>
                @endif
                @if ($peutReception)
                    <a href="{{ route('securite.index') }}" class="nav-link {{ request()->routeIs('securite.*') ? 'active' : '' }}">Sécurité</a>
                @endif
                @if ($estAdmin)
                    <a href="{{ route('comptes.index') }}" class="nav-link {{ request()->routeIs('comptes.*') ? 'active' : '' }}">Comptes</a>
                @endif
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="topnav-logout">
                @csrf
                <button type="submit" class="btn btn-sm">Déconnexion ({{ auth()->user()->name }})</button>
            </form>
        </header>
        <main class="main">
            <div class="topbar">
                <div>
                    <h1>@yield('title', 'Tableau de bord')</h1>
                    @hasSection('subtitle')
                        <p class="page-subtitle">@yield('subtitle')</p>
                    @endif
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
