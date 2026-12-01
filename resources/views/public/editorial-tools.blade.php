{{-- Bootstrap's offcanvas handles focus, Escape, mobile scrolling and the backdrop. --}}
<div class="offcanvas offcanvas-start editorial-drawer" tabindex="-1" id="editorialMenu" aria-labelledby="editorialMenuTitle">
    <div class="offcanvas-header px-4 py-4">
        <h2 class="h5 mb-0" id="editorialMenuTitle">SmartWays Group</h2>
        <button class="btn-close" type="button" data-bs-dismiss="offcanvas" aria-label="{{ $locale === 'fr' ? 'Fermer' : 'Close' }}"></button>
    </div>
    <div class="offcanvas-body px-4">
        <nav class="editorial-drawer-links d-grid gap-3" aria-label="{{ $locale === 'fr' ? 'Navigation latérale' : 'Side navigation' }}">
            @foreach ($navigation as $item)
                <a href="{{ $link($item) }}" @if ($active === $item) aria-current="page" @endif>{{ $copy[$item] }}</a>
                @if ($item === 'services' && $services->isNotEmpty())
                    <ul class="list-unstyled ps-3 mb-0">
                        @foreach ($services as $drawerService)
                            <li class="mb-2"><a href="{{ $link('service', ['service' => $drawerService->id]) }}">{{ $drawerService->product_name }}</a></li>
                        @endforeach
                    </ul>
                @endif
            @endforeach
        </nav>
        <div class="d-flex flex-wrap gap-3 align-items-center mt-4">
            <a href="{{ $link('quote') }}" class="btn btn-primary rounded-pill">{{ $copy['quote'] }}</a>
            <a href="{{ $alternate }}" hreflang="{{ $targetLocale }}" lang="{{ $targetLocale }}">{{ $targetLanguage }}</a>
        </div>
    </div>
</div>

{{-- The pointer decoration never replaces the native cursor or captures clicks. --}}
<div class="editorial-pointer" aria-hidden="true" hidden></div>
<button class="btn editorial-theme" type="button" aria-pressed="false" aria-label="{{ $locale === 'fr' ? 'Thème sombre' : 'Dark theme' }}">
    <i class="fas fa-sun" aria-hidden="true"></i><i class="fas fa-moon" aria-hidden="true"></i>
</button>
<a href="#editorial-top" class="editorial-back-top" hidden>{{ $locale === 'fr' ? 'Retour en haut' : 'Back to top' }}</a>
