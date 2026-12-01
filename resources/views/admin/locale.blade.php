<div class="dropdown">
    <button class="btn btn-text-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-label="{{ app()->isLocale('fr') ? 'Langue' : 'Language' }}">
        <span class="icon-base bx bx-globe me-1" aria-hidden="true"></span>{{ strtoupper(app()->getLocale()) }}
    </button>
    <div class="dropdown-menu dropdown-menu-end">
        @foreach (['fr' => 'Français', 'en' => 'English'] as $code => $label)
            <form method="post" action="{{ route('admin.locale', $code) }}">
                @csrf
                <button class="dropdown-item @if (app()->isLocale($code)) active @endif" lang="{{ $code }}">{{ $label }}</button>
            </form>
        @endforeach
    </div>
</div>
