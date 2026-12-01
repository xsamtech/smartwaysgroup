@php
    $copy = trans('auth_ui.errors.'.$code);
    if (! is_array($copy)) {
        $copy = trans('auth_ui.errors.default');
    }
@endphp

@extends('admin.layout', ['title' => $copy['title']])

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-misc.css') }}">
@endpush

@section('body')
    <main class="container-xxl container-p-y">
        <div class="misc-wrapper">
            <h1 class="display-1 mb-2 mx-2">{{ $code }}</h1>
            <h2 class="h4 mb-2 mx-2">{{ $copy['title'] }}</h2>
            <p class="mb-6 mx-2">{{ $copy['description'] }}</p>
            <a href="{{ route('admin.login') }}" class="btn btn-primary">{{ __('auth_ui.back_to_login') }}</a>
            <div class="mt-6">
                <img src="{{ asset('assets/img/illustrations/page-misc-error-light.png') }}" alt="" width="500" class="img-fluid">
            </div>
        </div>
    </main>
@endsection
