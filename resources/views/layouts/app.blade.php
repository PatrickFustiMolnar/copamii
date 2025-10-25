<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Copamii')</title>
    <meta name="description" content="Plateforme communautaire pour échanger, partager et voyager ensemble">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('additional-head')
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="nav-brand">
                <h1><a href="{{ route('home') }}">Copamii</a></h1>
            </div>
            <nav class="nav">
                <ul>
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a></li>
                    <li><a href="{{ route('produits.index') }}" class="{{ request()->routeIs('produits.*') ? 'active' : '' }}">Produits</a></li>
                    <li><a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">Services</a></li>
                    <li><a href="{{ route('covoiturage.index') }}" class="{{ request()->routeIs('covoiturage.*') ? 'active' : '' }}">Covoiturage</a></li>
                    @auth
                        <li><a href="{{ route('messages.index') }}" class="{{ request()->routeIs('messages.*') ? 'active' : '' }}">Messages</a></li>
                        <li><a href="{{ route('analytics.dashboard') }}" class="{{ request()->routeIs('analytics.*') ? 'active' : '' }}">Analytics</a></li>
                    @endauth
                </ul>
            </nav>
            
            <div class="auth-nav">
                @auth
                    <div class="user-menu">
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <div class="user-dropdown">
                            <a href="{{ route('profile') }}">Mon Profil</a>
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="logout-btn">Déconnexion</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="auth-links">
                        <a href="{{ route('login') }}" class="btn btn-secondary">Connexion</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Inscription</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Copamii. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
