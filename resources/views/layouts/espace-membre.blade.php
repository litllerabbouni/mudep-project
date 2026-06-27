<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Espace membre') — MUDEP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8f9fa; }
        .navbar-espace { background: #fff; border-bottom: 2px solid #F7941D; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        .navbar-espace .navbar-brand { color: #F7941D; font-weight: 700; }
        .nav-link-espace { color: #5A5A5A; font-weight: 500; }
        .nav-link-espace:hover, .nav-link-espace.active { color: #F7941D; }
        .nav-link-espace.active { font-weight: 600; }
        .mudep-layout-container { max-width: 960px; margin-left: auto; margin-right: auto; padding-left: 24px; padding-right: 24px; }
        .card-espace { border: none; border-radius: 10px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light navbar-espace py-3">
        <div class="mudep-layout-container w-100 d-flex flex-wrap align-items-center">
            <a class="navbar-brand me-4" href="{{ route('espace-membre.index') }}">MUDEP — Espace membre</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarEspace" aria-controls="navbarEspace" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarEspace">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-espace {{ request()->routeIs('espace-membre.index') ? 'active' : '' }}" href="{{ route('espace-membre.index') }}">
                            <i class="bi bi-house-door me-1"></i> Mon espace
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-espace {{ request()->routeIs('espace-membre.profil*') ? 'active' : '' }}" href="{{ route('espace-membre.profil') }}">
                            <i class="bi bi-person me-1"></i> Mon profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-espace {{ request()->routeIs('espace-membre.cotisations') ? 'active' : '' }}" href="{{ route('espace-membre.cotisations') }}">
                            <i class="bi bi-wallet2 me-1"></i> Mes cotisations
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small d-none d-md-inline">{{ auth()->user()->member->full_name ?? '' }}</span>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">Site MUDEP</a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Déconnexion</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="mudep-layout-container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
