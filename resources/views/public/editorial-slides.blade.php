{{-- The principal slides reuse the site's existing copy, assets and localized links. --}}
@php
    $slides = [
        ['home', 'hero', 'products'],
        ['products', 'catalog', 'products'],
        ['mining', 'mining', 'mining'],
    ];
@endphp
<div id="editorialSlides" class="carousel slide site-hero editorial-slides" data-editorial-slides tabindex="0"
    role="region" aria-label="{{ $locale === 'fr' ? 'Présentation SmartWays' : 'SmartWays overview' }}">
    <div class="carousel-inner">
        @foreach ($slides as [$slidePage, $photo, $destination])
            <div @class(['carousel-item', 'active' => $loop->first, 'editorial-image-start' => $loop->even])>
                <img src="{{ $image($photo) }}" class="site-hero-image w-100" alt=""
                    loading="{{ $loop->first ? 'eager' : 'lazy' }}" @if ($loop->first) fetchpriority="high" @endif>
                <div class="carousel-caption-2 site-hero-caption">
                    <div class="container"><div class="site-hero-copy">
                        @if ($loop->first)
                            <h1 class="display-4 mb-3">{{ $copy['pages'][$slidePage][0] }}</h1>
                        @else
                            <h2 class="display-4 mb-3">{{ $copy['pages'][$slidePage][0] }}</h2>
                        @endif
                        <p class="lead mb-4">{{ $copy['pages'][$slidePage][1] }}</p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ $link('quote') }}" class="btn btn-primary rounded-pill py-3 px-4">{{ $copy['quote'] }}</a>
                            <a href="{{ $link($destination) }}" class="btn btn-outline-light rounded-pill py-3 px-4">{{ $loop->first ? $copy['discover'] : $copy['browse'] }}</a>
                        </div>
                    </div></div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="container editorial-slide-controls d-flex align-items-center justify-content-end gap-2 py-3">
        <output class="me-3" data-slide-count aria-live="polite">1 / {{ count($slides) }}</output>
        <button class="btn editorial-arrow" type="button" data-slide-autoplay
            data-pause-label="{{ $locale === 'fr' ? 'Mettre le diaporama en pause' : 'Pause slideshow' }}"
            data-play-label="{{ $locale === 'fr' ? 'Reprendre le diaporama' : 'Resume slideshow' }}"
            aria-label="{{ $locale === 'fr' ? 'Mettre le diaporama en pause' : 'Pause slideshow' }}"><i class="fas fa-pause" aria-hidden="true"></i></button>
        <button class="btn editorial-arrow" type="button" data-slide-step="-1" aria-label="{{ $locale === 'fr' ? 'Diapositive précédente' : 'Previous slide' }}">←</button>
        <button class="btn editorial-arrow" type="button" data-slide-step="1" aria-label="{{ $locale === 'fr' ? 'Diapositive suivante' : 'Next slide' }}">→</button>
    </div>
</div>
