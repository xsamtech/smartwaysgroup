<!doctype html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $page[0] }} | SmartWays Group</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($page[1]), 160) }}">
    {{-- The backup is browsable, while search engines index the main version. --}}
    <link rel="canonical" href="{{ $canonical }}">
    @if ($isBackup)
        <meta name="robots" content="noindex, follow">
    @endif
    <link rel="alternate" hreflang="{{ $locale === 'fr' ? 'en' : 'fr' }}" href="{{ $alternate }}">
    @include('favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" rel="stylesheet">
    <link href="{{ asset('assets/public-site/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/public-site/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/public-site/css/smartways.css') }}" rel="stylesheet">
    @unless ($isBackup)
        <link href="{{ asset('assets/public-site/css/editorial.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/public-site/css/interactions.css') }}?v={{ filemtime(public_path('assets/public-site/css/interactions.css')) }}" rel="stylesheet">
        {{-- Restore the saved theme before the first paint. --}}
        <script>try { if (localStorage.getItem('smartways-theme') === 'dark') document.documentElement.dataset.publicTheme = 'dark'; } catch {}</script>
    @endunless
</head>
<body id="editorial-top" @class(['public-editorial' => ! $isBackup, 'editorial-home' => ! $isBackup && $section === 'home'])>
@php
    $navigation = ['home', 'services', 'mining', 'about', 'contact'];
    $active = $section === 'service' ? 'services' : $section;
    $targetLocale = $locale === 'fr' ? 'en' : 'fr';
    $targetLanguage = $targetLocale === 'en' ? 'English' : 'Français';
@endphp
<a href="#content" class="visually-hidden-focusable position-absolute top-0 start-0 z-index-1 bg-white p-2">{{ $copy['skip'] }}</a>
<header @class(['site-header sticky-top shadow-sm', 'bg-white' => $isBackup])>
    <nav class="navbar navbar-expand-lg navbar-light site-navbar" aria-label="{{ $locale === 'fr' ? 'Navigation principale' : 'Main navigation' }}">
        <div class="container-fluid px-3 px-lg-4">
            @unless ($isBackup)
                <button class="btn editorial-menu-button me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#editorialMenu" aria-controls="editorialMenu" aria-label="{{ $copy['menu'] }}">
                    <span aria-hidden="true"></span><span aria-hidden="true"></span>
                </button>
            @endunless
            <a class="navbar-brand me-auto" href="{{ $link('home') }}">
                <img src="{{ asset('assets/img/logo.png') }}" width="157" height="45" alt="SmartWays Group">
                @unless ($isBackup)
                    <img src="{{ asset('assets/img/logo-reverse.png') }}" class="editorial-dark-logo" width="157" height="45" alt="SmartWays Group">
                @endunless
            </a>
            @if ($isBackup)
            <a class="btn btn-primary rounded-pill d-lg-none mx-2 quote-link" href="{{ $link('quote') }}">{{ $copy['quote'] }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavigation"
                aria-controls="publicNavigation" aria-expanded="false" aria-label="{{ $copy['menu'] }}"><span class="navbar-toggler-icon"></span></button>
            @endif
            <div class="collapse navbar-collapse" id="publicNavigation">
                <ul class="navbar-nav mx-auto">
                    @foreach ($navigation as $item)
                        @if ($item === 'services')
                            <li class="nav-item dropdown">
                                <button class="nav-link dropdown-toggle @if ($active === $item) active @endif" type="button" data-bs-toggle="dropdown" aria-expanded="false">{{ $copy[$item] }}</button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ $link('services') }}">{{ $copy['all_services'] }}</a></li>
                                    @foreach ($services as $itemService)
                                        <li><a class="dropdown-item" href="{{ $link('service', ['service' => $itemService->id]) }}">{{ $itemService->product_name }}</a></li>
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link @if ($active === $item) active @endif" @if ($active === $item) aria-current="page" @endif href="{{ $link($item) }}">{{ $copy[$item] }}</a></li>
                        @endif
                    @endforeach
                </ul>
                <div class="d-flex align-items-center gap-3 py-2 py-lg-0">
                    <a class="site-language" href="{{ $alternate }}" hreflang="{{ $targetLocale }}" lang="{{ $targetLocale }}" aria-label="{{ $targetLanguage }}" title="{{ $targetLanguage }}">
                        @if ($targetLocale === 'en')
                            <svg width="24" height="16" viewBox="0 0 60 40" aria-hidden="true">
                                <path fill="#012169" d="M0 0h60v40H0z"/>
                                <path stroke="#fff" stroke-width="8" d="m0 0 60 40m0-40L0 40"/>
                                <path stroke="#c8102e" stroke-width="3" d="m0 0 60 40m0-40L0 40"/>
                                <path stroke="#fff" stroke-width="13" d="M30 0v40M0 20h60"/>
                                <path stroke="#c8102e" stroke-width="7" d="M30 0v40M0 20h60"/>
                            </svg>
                        @else
                            <svg width="24" height="16" viewBox="0 0 3 2" aria-hidden="true">
                                <path fill="#002395" d="M0 0h1v2H0z"/>
                                <path fill="#fff" d="M1 0h1v2H1z"/>
                                <path fill="#ed2939" d="M2 0h1v2H2z"/>
                            </svg>
                        @endif
                    </a>
                    <a class="btn btn-primary rounded-pill d-none d-lg-inline-block quote-link" href="{{ $link('quote') }}">{{ $copy['quote'] }}</a>
                </div>
            </div>
        </div>
    </nav>
</header>
@unless ($isBackup)
    @include('public.editorial-tools')
@endunless

<main id="content">
    @yield('content')
</main>

<footer class="container-fluid footer bg-dark text-white py-5">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <a class="d-inline-block mb-3 rounded" href="{{ $link('home') }}"><img src="{{ asset('assets/img/logo-reverse.png') }}" width="280" alt="SmartWays Group"></a>
                <p>{{ $copy['pages']['home'][0] }}</p>
            </div>
            <div class="col-lg-4">
                <div class="d-flex gap-3 flex-wrap">
                    @foreach (['products', 'services', 'sourcing', 'contact'] as $item)
                        <a class="text-white" href="{{ $link($item) }}">{{ $copy[$item] }}</a>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-3"><a class="btn btn-primary rounded-pill" href="{{ $link('quote') }}">{{ $copy['quote'] }}</a></div>
        </div>
        <div class="border-top border-secondary pt-3 mt-3 small d-flex flex-wrap gap-3 justify-content-between">
            <span>© {{ now()->year }} <strong>SmartWays Group</strong>. {{ $copy['rights'] }}</span>
            <span>Designed by <a class="text-white" href="https://xanderssamoth.xsamtech.com">Xanders Samoth</a></span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
@unless ($isBackup)
    <script src="{{ asset('assets/public-site/js/editorial.js') }}?v={{ filemtime(public_path('assets/public-site/js/editorial.js')) }}" defer></script>
@endunless
@stack('scripts')
</body>
</html>
