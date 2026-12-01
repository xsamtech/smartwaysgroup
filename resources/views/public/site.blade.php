@extends('public.layout')

@php
    $image = fn (string $name) => asset('assets/public-site/img/smartways-'.$name.'.webp');
    $equipmentIcons = ['water', 'cog', 'wrench', 'bolt', 'hard-hat', 'wrench', 'package', 'truck', 'filter', 'building', 'solar-panel', 'search'];
    $catalog = $categories->isNotEmpty()
        ? $categories->map(fn ($entry) => [$entry->category_name, $entry->category_description, $link('category', ['category' => $entry->id])])->all()
        : array_map(fn ($entry) => [...$entry, $link('quote', ['category' => $entry[0]])], $copy['catalog']);
@endphp

@section('content')
    {{-- Shared editorial content. The selected stylesheet controls presentation. --}}
    @if ($section === 'home')
        @unless ($isBackup)
            @include('public.editorial-slides')
        @else
        <div class="carousel site-hero">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ $image('hero') }}" class="site-hero-image w-100" alt="" fetchpriority="high">
                    <div class="carousel-caption-2 site-hero-caption">
                        <div class="container">
                            <div class="site-hero-copy">
                                <h1 class="display-4 text-white mb-3">{{ $page[0] }}</h1>
                                <p class="lead text-white mb-4">{{ $page[1] }}</p>
                                <div class="d-flex flex-wrap gap-3">
                                    <a href="{{ $link('quote') }}" class="btn btn-primary rounded-pill py-3 px-4">{{ $copy['quote'] }}</a>
                                    <a href="{{ $link('products') }}" class="btn btn-outline-light rounded-pill py-3 px-4">{{ $copy['discover'] }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endunless
    @else
        <div class="container-fluid bg-breadcrumb site-breadcrumb">
            <div class="container py-4">
                <nav aria-label="{{ $locale === 'fr' ? 'Fil d’Ariane' : 'Breadcrumb' }}">
                    <ol class="breadcrumb mb-3">
                        <li class="breadcrumb-item"><a href="{{ $link('home') }}">{{ $copy['home'] }}</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ $page[0] }}</li>
                    </ol>
                </nav>
                <h1 class="display-5 text-white">{{ $page[0] }}</h1>
                <p class="lead text-white mb-0 site-lead">{{ $page[1] }}</p>
            </div>
        </div>
    @endif

    @if (in_array($section, ['home', 'products'], true))
        <section class="container py-5">
            <div class="row g-4 align-items-center mb-4">
                <div class="col-lg-7">
                    <h2 class="display-6 mb-3">{{ $copy['category_title'] }}</h2>
                    <p class="lead mb-0">{{ $copy['category_intro'] }}</p>
                </div>
                <div class="col-lg-5">
                    <img src="{{ $image('catalog') }}" class="img-fluid rounded site-feature-photo" loading="lazy" alt="{{ $copy['illustration'] }}">
                </div>
            </div>
            @include('public.cards', ['items' => $catalog, 'icons' => $equipmentIcons])
        </section>
    @elseif ($section === 'category')
        <section class="container py-5">
            @if ($products->isEmpty())
                <p>{{ $copy['empty_products'] }}</p>
            @else
                @include('public.cards', ['items' => $products->map(fn ($product) => [$product->product_name, $product->product_description, $link('quote', ['category' => $product->product_name])])->all(), 'icons' => $equipmentIcons])
            @endif
        </section>
    @endif

    @if (in_array($section, ['home', 'about'], true))
        <section class="bg-light py-5 site-method">
            <div class="container">
                <h2 class="display-6">{{ $copy['approach'] }}</h2>
                <p class="lead mb-4">{{ $copy['approach_intro'] }}</p>
                @include('public.cards', ['items' => $copy['steps'], 'icons' => ['search', 'check-shield', 'detail', 'clipboard', 'truck', 'support']])
            </div>
        </section>
    @endif

    @if (in_array($section, ['home', 'sectors'], true))
        <section class="container py-5">
            <h2 class="display-6 mb-4">{{ $copy['pages']['sectors'][0] }}</h2>
            @php
                $sectorCards = $copy['sector_cards'];
                $sectorCards[0][] = $link('mining');
            @endphp
            @include('public.cards', ['items' => $sectorCards, 'icons' => ['buildings', 'bolt', 'cog', 'package', 'broadcast', 'hard-hat']])
        </section>
    @endif

    @if (in_array($section, ['home', 'services'], true))
        <section class="bg-light py-5">
            <div class="container">
                <h2 class="display-6 mb-4">{{ $copy['capabilities'] }}</h2>
                @include('public.cards', ['items' => $copy['capability_cards'], 'icons' => ['package', 'truck', 'hard-hat', 'bolt', 'bar-chart-alt-2']])
                @if ($section === 'services' && $services->isNotEmpty())
                    <h2 class="h3 mt-5 mb-4">{{ $copy['service_catalog'] }}</h2>
                    @include('public.cards', ['items' => $services->map(fn ($entry) => [$entry->product_name, $entry->product_description, $link('service', ['service' => $entry->id])])->all(), 'icons' => ['briefcase']])
                @endif
            </div>
        </section>
    @endif

    @if ($section === 'home' || $section === 'mining')
        <section class="container py-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <img src="{{ $image('mining') }}" class="img-fluid rounded site-feature-photo" loading="lazy" alt="{{ $copy['illustration'] }}">
                </div>
                <div class="col-lg-6">
                    <h2 class="display-6">{{ $section === 'home' ? $copy['pages']['mining'][0] : $copy['mining_platforms'] }}</h2>
                    <p class="lead">{{ $copy['pages']['mining'][1] }}</p>
                    <a class="btn btn-primary rounded-pill" href="{{ $section === 'home' ? $link('mining') : $link('quote', ['category' => 'Mining Solutions']) }}">{{ $section === 'home' ? $copy['browse'] : $copy['quote'] }}</a>
                </div>
            </div>
            @if ($section === 'mining')
                <div class="mt-4">@include('public.cards', ['items' => $copy['mining_cards'], 'icons' => $equipmentIcons])</div>
                <h2 class="h3 mt-5 mb-4">{{ $copy['mining_starts'] }}</h2>
                @include('public.cards', ['items' => $copy['mining_start'], 'icons' => ['water', 'wrench', 'hard-hat']])
            @endif
        </section>
    @endif

    @if (in_array($section, ['home', 'sourcing', 'about'], true))
        <section class="bg-dark site-sourcing py-5">
            <div class="container">
                <div class="row align-items-end g-4 mb-4">
                    <div class="col-lg">
                        <h2 class="display-6 text-white">{{ $copy['sourcing_title'] }}</h2>
                        <p class="lead text-white mb-0">{{ $copy['sourcing_intro'] }}</p>
                    </div>
                    @if ($section !== 'sourcing')
                        <div class="col-lg-auto"><a class="btn btn-outline-light rounded-pill" href="{{ $link('sourcing') }}">{{ $copy['browse'] }}</a></div>
                    @endif
                </div>
                @include('public.cards', ['items' => $copy['locations'], 'icons' => ['map-pin', 'globe', 'package', 'world', 'world']])
            </div>
        </section>
    @endif

    @if ($section === 'projects')
        <section class="container py-5"><p class="lead mb-0">{{ $copy['project_policy'] }}</p></section>
    @endif

    @if ($section === 'contact')
        <section class="container py-5">
            <h2 class="h3 mb-4">{{ $copy['contact_intro'] }}</h2>
            <div class="row g-3">
                @foreach (['general' => 'contact', 'procurement' => 'procurement', 'commercial' => 'commercial', 'career' => 'career', 'finance' => 'finance'] as $key => $address)
                    <div class="col-md-6 col-xl-4"><div class="border rounded h-100 p-4">
                        <h3 class="h5">{{ $copy[$key] }}</h3>
                        <a class="text-break" href="mailto:{{ $address }}@smartwayscongo.com">{{ $address }}@smartwayscongo.com</a>
                    </div></div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($section === 'quote')
        @include('public.quote')
    @else
        <section class="bg-light py-5">
            <div class="container d-flex flex-wrap gap-3 justify-content-between align-items-center">
                <h2 class="h3 mb-0">{{ $copy['next_step'] }}</h2>
                <a class="btn btn-primary rounded-pill py-3 px-4" href="{{ $link('quote', $service ? ['category' => $service->product_name] : ($category ? ['category' => $category->category_name] : [])) }}">{{ $copy['quote'] }}</a>
            </div>
        </section>
    @endif
@endsection
