@extends('admin.layout', ['title' => __('auth_ui.screens.'.$screen.'.title')])

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}">
@endpush

@section('body')
    <main class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="card px-sm-6 px-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-end">
                            @include('admin.locale')
                        </div>
                        <div class="app-brand justify-content-center">
                            <a href="{{ route('admin.login') }}" class="app-brand-link gap-2">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="Smartways" width="168" height="48" class="img-fluid">
                            </a>
                        </div>
                        <div id="auth-panel"></div>
                        <noscript>{{ __('auth_ui.javascript') }}</noscript>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        window.smartwaysAuth = {{ Illuminate\Support\Js::from([
            'screen' => $screen,
            'action' => $action,
            'csrf' => csrf_token(),
            'registrationUrl' => ($registrationOpen ?? false) ? route('register') : null,
            'loginUrl' => route('admin.login'),
            'forgotUrl' => route('password.request'),
            'values' => [
                'email' => old('email', is_string($email ?? null) ? $email : ''),
                'identifier' => old('identifier', ''),
                'firstname' => old('firstname', ''),
                'lastname' => old('lastname', ''),
                'surname' => old('surname', ''),
                'remember' => old('remember', false),
            ],
            'errors' => $errors->toArray(),
            'status' => session('status'),
            'fields' => __('admin.fields'),
            'text' => __('auth_ui'),
        ]) }};
    </script>
    @viteReactRefresh
    @vite('resources/js/auth.jsx')
@endpush
