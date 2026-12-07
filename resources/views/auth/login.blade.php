@extends('front.app')
@section('title', __('front.nav_login') . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @component('front.partials.auth-card', ['title' => __('front.nav_login'), 'subtitle' => __('front.login_subtitle')])
        <form method="POST" action="{{ route('login') }}">
            @csrf
            @include('front.partials.auth-field', ['name' => 'email', 'type' => 'email', 'label' => __('front.your_email'), 'autocomplete' => 'username', 'autofocus' => true])
            @include('front.partials.auth-field', ['name' => 'password', 'type' => 'password', 'label' => __('front.password'), 'autocomplete' => 'current-password'])
            <div class="d-flex justify-content-between align-items-center mb-4">
                <label><input type="checkbox" name="remember" class="me-2">{{ __('front.remember_me') }}</label>
                <a href="{{ route('password.request') }}">{{ __('front.forgot_password') }}</a>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-3">{{ __('front.nav_login') }}</button>
            <p class="text-center mt-4 mb-0">{{ __('front.no_account') }} <a href="{{ route('register') }}">{{ __('front.register') }}</a></p>
        </form>
    @endcomponent
@endsection
