@php
    $iconMap = [
        'water' => 'water', 'cog' => 'cog', 'wrench' => 'wrench', 'bolt' => 'bolt',
        'hard-hat' => 'hard-hat', 'package' => 'box', 'truck' => 'truck', 'filter' => 'filter',
        'building' => 'building', 'buildings' => 'industry', 'solar-panel' => 'solar-panel',
        'search' => 'search', 'check-shield' => 'shield-alt', 'detail' => 'file-alt',
        'clipboard' => 'clipboard-list', 'support' => 'headset', 'broadcast' => 'broadcast-tower',
        'bar-chart-alt-2' => 'chart-bar', 'briefcase' => 'briefcase', 'map-pin' => 'map-marker-alt',
        'globe' => 'globe-africa', 'world' => 'globe',
    ];
@endphp
<div class="row g-4 feature">
    @foreach ($items as $item)
        <div class="col-md-6 col-xl-4">
            <article class="feature-item site-feature h-100 p-4 border">
                <div class="site-feature-icon mb-3"><i class="fas fa-{{ $iconMap[$icons[$loop->index % count($icons)]] ?? 'box' }}" aria-hidden="true"></i></div>
                <h3 class="h5">{{ $item[0] }}</h3>
                @if (filled($item[1]))
                    <p @class(['mb-0' => empty($item[2])])>{{ $item[1] }}</p>
                @endif
                @if (! empty($item[2]))
                    <a class="fw-semibold mt-auto" href="{{ $item[2] }}">{{ $copy['browse'] }} <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                @endif
            </article>
        </div>
    @endforeach
</div>
