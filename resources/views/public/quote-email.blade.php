@foreach ($quote as $key => $value)
@if (filled($value))
{{ __('public_site.fields.'.$key) }}
{{ $value }}

@endif
@endforeach
