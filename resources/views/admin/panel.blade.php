@extends('admin.layout', ['title' => __('admin.pages.'.$section)])

@php
    $menu = [
        'dashboard' => 'bx-home-smile', 'notifications' => 'bx-bell', 'role' => 'bx-shield', 'user' => 'bx-user',
        'category' => 'bx-category', 'pricing' => 'bx-purchase-tag', 'product' => 'bx-package',
        'service' => 'bx-briefcase', 'post' => 'bx-news', 'payment' => 'bx-credit-card',
    ];
    $admin = auth()->user();
    $payload = [
        ...$data,
        'section' => $section,
        'locale' => app()->getLocale(),
        'text' => __('admin'),
        'csrf' => csrf_token(),
        'base' => route('admin.dashboard'),
        'self' => $admin->id,
        'errors' => $errors->toArray(),
        'intent' => old('_admin_intent'),
        'old' => \Illuminate\Support\Arr::except(session()->getOldInput(), ['password', '_token', '_method', '_admin_intent']),
    ];
@endphp

@section('body')
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="Smartways" width="140" height="40" class="img-fluid">
                    </a>
                    <a href="#" class="layout-menu-toggle menu-link text-large ms-auto"><span class="icon-base bx bx-chevron-left"></span></a>
                </div>
                <ul class="menu-inner py-1">
                    @foreach ($menu as $key => $icon)
                        <li class="menu-item @if ($section === $key) active @endif">
                            <a class="menu-link" href="{{ in_array($key, ['dashboard', 'notifications'], true) ? route('admin.'.$key) : route('admin.index', ['section' => $key]) }}">
                                <span class="menu-icon icon-base bx {{ $icon }}" aria-hidden="true"></span>
                                <span>{{ __('admin.pages.'.$key) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>
            <div class="layout-page">
                <nav id="layout-navbar" class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme">
                    <div class="layout-menu-toggle navbar-nav me-4 d-xl-none">
                        <a class="nav-item nav-link px-0" href="#" aria-label="{{ __('admin.pages.dashboard') }}"><span class="icon-base bx bx-menu"></span></a>
                    </div>
                    <div class="ms-auto d-flex align-items-center gap-3">
                        @include('admin.locale')
                        <div class="dropdown">
                            <button type="button" class="btn p-0" data-bs-toggle="dropdown" aria-label="{{ __('admin.pages.account') }}">
                                <span class="avatar">
                                    <img class="w-100 h-100 rounded-circle object-fit-cover" src="{{ $admin->avatar_url ?: asset('assets/img/avatars/1.png') }}" alt="">
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('admin.account') }}">{{ __('admin.pages.account') }}</a></li>
                                <li>
                                    <form method="post" action="{{ route('admin.logout') }}">
                                        @csrf
                                        <button class="dropdown-item">{{ __('admin.signout') }}</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
                <main class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h1 class="h4 mb-5">{{ __('admin.pages.'.$section) }}</h1>
                        @if (session('status'))
                            <div class="alert alert-success" role="status">{{ session('status') }}</div>
                        @endif
                        <div id="admin-panel"></div>
                    </div>
                </main>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
@endsection

@push('scripts')
    <script>window.smartwaysAdmin = {{ Illuminate\Support\Js::from($payload) }};</script>
    @viteReactRefresh
    @vite('resources/js/admin.jsx')
@endpush
