<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) — MUDEP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --mudep-orange: #F7941D;
            --mudep-orange-hover: #e58519;
            --mudep-orange-light: #FEF4E8;
            --mudep-green: #39B54A;
            --mudep-green-light: #E8F5E9;
            --mudep-brown: #2D2520;
            --mudep-brown-light: #5C4033;
            --mudep-muted: #6B7280;
            --mudep-white: #FFFFFF;
            --mudep-border: #E5E7EB;
            --mudep-shadow: 0 1px 3px rgba(0,0,0,0.06);
            --mudep-shadow-md: 0 4px 6px -1px rgba(0,0,0,0.08), 0 2px 4px -2px rgba(0,0,0,0.06);
            --mudep-shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.08), 0 4px 6px -4px rgba(0,0,0,0.04);
            --mudep-radius: 12px;
            --mudep-radius-sm: 8px;
            --space-section: 4rem;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--mudep-brown);
            font-size: 1rem;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        h1, .h1 { font-size: 2rem; font-weight: 700; line-height: 1.25; color: var(--mudep-brown); letter-spacing: -0.02em; }
        h2, .h2 { font-size: 1.5rem; font-weight: 700; line-height: 1.3; color: var(--mudep-brown); margin-bottom: 0.75rem; }
        h3, .h3 { font-size: 1.25rem; font-weight: 600; color: var(--mudep-brown); }
        h4, .h4 { font-size: 1.125rem; font-weight: 600; color: var(--mudep-brown); }
        h5, .h5 { font-size: 1rem; font-weight: 600; color: var(--mudep-brown); }
        .lead { font-size: 1.125rem; color: var(--mudep-muted); font-weight: 400; }
        .text-muted { color: var(--mudep-muted) !important; }
        @media (min-width: 768px) {
            h1, .h1 { font-size: 2.25rem; }
            h2, .h2 { font-size: 1.75rem; }
        }
        .mudep-layout-container {
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1.25rem;
            padding-right: 1.25rem;
        }
        @media (min-width: 768px) {
            .mudep-layout-container { padding-left: 2rem; padding-right: 2rem; }
        }
        .mudep-section { padding-top: var(--space-section); padding-bottom: var(--space-section); }
        .mudep-section-sm { padding-top: 2.5rem; padding-bottom: 2.5rem; }
        .navbar-mudep {
            background: var(--mudep-white) !important;
            border-bottom: 1px solid var(--mudep-border);
            box-shadow: var(--mudep-shadow);
            min-height: 72px;
            align-items: center;
        }
        .navbar-mudep .mudep-layout-container { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; width: 100%; gap: 0.75rem; }
        .navbar-mudep .navbar-brand {
            color: var(--mudep-orange) !important;
            font-weight: 700;
            font-size: 1.35rem;
            letter-spacing: -0.02em;
            margin-right: 2rem;
            padding: 0;
            line-height: 1.2;
            transition: opacity 0.2s ease;
        }
        .navbar-mudep .navbar-brand:hover { opacity: 0.9; }
        .nav-link-mudep {
            color: var(--mudep-brown-light) !important;
            font-weight: 500;
            font-size: 0.9375rem;
            padding: 0.5rem 0.75rem !important;
            border-radius: var(--mudep-radius-sm);
            transition: color 0.2s ease, background 0.2s ease;
        }
        .nav-link-mudep:hover { color: var(--mudep-orange) !important; background: var(--mudep-orange-light) !important; }
        .nav-link-mudep.active { color: var(--mudep-orange) !important; font-weight: 600; background: var(--mudep-orange-light) !important; }
        .btn-mudep-primary {
            background: var(--mudep-orange);
            border: none;
            color: var(--mudep-white);
            font-weight: 600;
            font-size: 0.9375rem;
            padding: 0.5rem 1.25rem;
            border-radius: var(--mudep-radius-sm);
            transition: background 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }
        .btn-mudep-primary:hover {
            background: var(--mudep-orange-hover);
            color: var(--mudep-white);
            transform: translateY(-1px);
            box-shadow: var(--mudep-shadow-md);
        }
        .btn-mudep-primary:active { transform: translateY(0); }
        .btn-mudep-outline {
            border: 2px solid var(--mudep-orange);
            color: var(--mudep-orange);
            background: transparent;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.45rem 1rem;
            border-radius: var(--mudep-radius-sm);
            transition: background 0.2s ease, color 0.2s ease, transform 0.15s ease;
        }
        .btn-mudep-outline:hover { background: var(--mudep-orange); color: var(--mudep-white); transform: translateY(-1px); }
        .btn-mudep-outline.btn-sm { padding: 0.35rem 0.75rem; font-size: 0.8125rem; }
        .text-mudep-orange { color: var(--mudep-orange) !important; }
        .text-mudep-green { color: var(--mudep-green) !important; }
        .bg-mudep-light { background: #FAFAF9; }
        .mudep-card {
            background: var(--mudep-white);
            border-radius: var(--mudep-radius);
            box-shadow: var(--mudep-shadow);
            border: 1px solid var(--mudep-border);
            overflow: hidden;
            transition: box-shadow 0.25s ease, transform 0.25s ease;
        }
        .mudep-card:hover { box-shadow: var(--mudep-shadow-lg); transform: translateY(-2px); }
        .mudep-card .card-body { padding: 1.5rem; }
        @media (min-width: 768px) { .mudep-card .card-body { padding: 1.75rem; } }
        .mudep-card-accent { border-top: 4px solid var(--mudep-orange); }
        .mudep-card .card-title { margin-bottom: 0.5rem; font-weight: 600; color: var(--mudep-brown); }
        .form-label { font-weight: 600; font-size: 0.875rem; color: var(--mudep-brown); margin-bottom: 0.375rem; }
        .form-control, .form-select {
            border: 1px solid var(--mudep-border);
            border-radius: var(--mudep-radius-sm);
            padding: 0.625rem 0.875rem;
            font-size: 1rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--mudep-orange);
            box-shadow: 0 0 0 3px rgba(247, 148, 29, 0.15);
            outline: none;
        }
        .form-control::placeholder { color: #9CA3AF; }
        .footer-mudep {
            background: #1F2937;
            color: #E5E7EB;
            padding-top: 3rem;
            padding-bottom: 2rem;
        }
        .footer-mudep .footer-brand { font-weight: 700; font-size: 1.25rem; }
        .footer-mudep .footer-brand .brand-accent { color: var(--mudep-orange); }
        .footer-mudep .footer-section-title {
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #fff;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--mudep-orange);
        }
        .footer-mudep .footer-links { list-style: none; padding-left: 0; margin-bottom: 0; }
        .footer-mudep .footer-links li { margin-bottom: 0.5rem; }
        .footer-mudep .footer-links a {
            color: #D1D5DB;
            text-decoration: none;
            font-size: 0.9375rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: color 0.2s ease;
        }
        .footer-mudep .footer-links a:hover { color: #fff; }
        .footer-mudep .footer-links .link-arrow { color: var(--mudep-orange); font-size: 0.75rem; }
        .footer-mudep .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            color: #D1D5DB;
            font-size: 0.9375rem;
        }
        .footer-mudep .footer-contact-item i { color: var(--mudep-orange); margin-top: 0.2rem; }
        .footer-mudep .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 2.5rem;
            padding-top: 1.5rem;
            text-align: center;
        }
        .footer-mudep .footer-bottom p { font-size: 0.875rem; color: #9CA3AF; margin: 0; }
        @keyframes mudep-fade-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .mudep-animate-in { animation: mudep-fade-in 0.5s ease forwards; }
        .mudep-animate-in-delay-1 { animation: mudep-fade-in 0.5s ease 0.1s forwards; opacity: 0; }
        .mudep-animate-in-delay-2 { animation: mudep-fade-in 0.5s ease 0.2s forwards; opacity: 0; }
        /* Forcer l’affichage du menu navbar (conflit Tailwind/Bootstrap évité) */
        @media (min-width: 992px) {
            .navbar-mudep .navbar-collapse { display: flex !important; visibility: visible !important; flex-grow: 1; justify-content: flex-end; align-items: center; }
            .navbar-mudep .navbar-nav { display: flex !important; flex-direction: row !important; align-items: center; gap: 0.25rem; }
            .navbar-mudep .nav-item { display: flex; align-items: center; }
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: { 'mudep-orange': '#F7941D', 'mudep-green': '#39B54A', 'mudep-brown': '#6B4F2A' }
            }}
        };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>
<body class="bg-mudep-light">
    {{-- Menu unique sur toutes les pages (style image : ligne bleue, lien actif orange souligné, bouton Adhérer orange) --}}
    <nav class="navbar navbar-expand-lg navbar-light navbar-mudep py-2 py-lg-3 sticky-top">
        <div class="mudep-layout-container w-100">
            <a class="navbar-brand" href="{{ route('home') }}">MUDEP</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link nav-link-mudep {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-mudep {{ request()->routeIs('actualites.*') ? 'active' : '' }}" href="{{ route('actualites.index') }}">Actualités</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-mudep {{ request()->routeIs('projets.*') ? 'active' : '' }}" href="{{ route('projets.index') }}">Projets</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-mudep {{ Route::is('organes') ? 'active' : '' }}" href="{{ route('organes') }}">Organes</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-mudep {{ Route::is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                    @auth
                        @if(auth()->user()->member_id)
                            <li class="nav-item"><a class="nav-link nav-link-mudep {{ request()->routeIs('espace-membre.*') ? 'active' : '' }}" href="{{ route('espace-membre.index') }}">Espace membre</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link nav-link-mudep" href="{{ route('login') }}">Connexion</a></li>
                        @endif
                    @else
                        <li class="nav-item"><a class="nav-link nav-link-mudep" href="{{ route('login') }}">Espace membre</a></li>
                    @endauth
                    <li class="nav-item"><a class="btn btn-mudep-primary btn-sm" href="{{ route('adhesion.create') }}">Adhérer</a></li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('hero_modern')

    <main>
        @if(session('success'))
            <div class="mudep-layout-container mt-3"><div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
        @endif
        @if(session('error'))
            <div class="mudep-layout-container mt-3"><div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
        @endif
        @yield('content')
    </main>

    @php $footerInfo = \App\Models\MutuelleInfo::getInstance(); @endphp
    <footer class="footer-mudep py-5 mt-5">
        <div class="mudep-layout-container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="footer-brand mb-3">
                        <span class="brand-accent">MUDEP</span>
                    </div>
                    <p class="small mb-3 opacity-90">
                        {{ $footerInfo && $footerInfo->name ? $footerInfo->name : 'Mutuelle pour le Développement de Pliké-Totokro' }}.
                        Solidarité et entraide au service de la communauté.
                    </p>
                    <h6 class="footer-section-title">Suivez-nous</h6>
                    <div class="d-flex gap-2">
                        <a href="#" class="rounded-circle bg-secondary bg-opacity-50 d-flex align-items-center justify-content-center text-white" style="width: 36px; height: 36px;" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="rounded-circle bg-secondary bg-opacity-50 d-flex align-items-center justify-content-center text-white" style="width: 36px; height: 36px;" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="rounded-circle bg-secondary bg-opacity-50 d-flex align-items-center justify-content-center text-white" style="width: 36px; height: 36px;" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <h6 class="footer-section-title">Informations</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}"><span class="link-arrow">→</span> À propos de nous</a></li>
                        <li><a href="{{ route('actualites.index') }}"><span class="link-arrow">→</span> Actualités</a></li>
                        <li><a href="{{ route('projets.index') }}"><span class="link-arrow">→</span> Projets</a></li>
                        <li><a href="{{ route('organes') }}"><span class="link-arrow">→</span> Organes</a></li>
                        <li><a href="{{ route('contact') }}"><span class="link-arrow">→</span> Contact</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <h6 class="footer-section-title">Navigation</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}"><span class="link-arrow">→</span> Accueil</a></li>
                        <li><a href="{{ route('contact') }}"><span class="link-arrow">→</span> Contact</a></li>
                        <li><a href="{{ route('adhesion.create') }}"><span class="link-arrow">→</span> Adhérer</a></li>
                    </ul>
                </div>
                <div class="col-12 col-md-4 col-lg-4">
                    <h6 class="footer-section-title">Contact</h6>
                    @if($footerInfo)
                        @if($footerInfo->adresse || $footerInfo->ville)
                            <div class="footer-contact-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>
                                    @if($footerInfo->adresse){{ $footerInfo->adresse }}<br>@endif
                                    @if($footerInfo->ville){{ $footerInfo->ville }}@if($footerInfo->pays){{ ', ' . $footerInfo->pays }}@endif @endif
                                </span>
                            </div>
                        @endif
                        @if($footerInfo->telephone)
                            <div class="footer-contact-item">
                                <i class="bi bi-telephone"></i>
                                <a href="tel:{{ $footerInfo->telephone }}" class="text-decoration-none text-inherit">{{ $footerInfo->telephone }}</a>
                            </div>
                        @endif
                        @if($footerInfo->email)
                            <div class="footer-contact-item">
                                <i class="bi bi-envelope"></i>
                                <a href="mailto:{{ $footerInfo->email }}" class="text-decoration-none text-inherit">{{ $footerInfo->email }}</a>
                            </div>
                        @endif
                        @if(!$footerInfo->adresse && !$footerInfo->ville && !$footerInfo->telephone && !$footerInfo->email)
                            <p class="small opacity-75 mb-0">Coordonnées à configurer dans l’administration.</p>
                        @endif
                    @else
                        <p class="small opacity-75 mb-0">Coordonnées à configurer dans l’administration.</p>
                    @endif
                </div>
            </div>
            <div class="footer-bottom text-center">
                <p class="mb-0 small">&copy; {{ date('Y') }} MUDEP. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
