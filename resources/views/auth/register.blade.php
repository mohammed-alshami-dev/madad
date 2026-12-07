@extends('front.app')
@section('title', __('front.register') . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @component('front.partials.auth-card', ['title' => __('front.register'), 'subtitle' => __('front.register_subtitle')])
        <form method="POST" action="{{ route('register') }}">
            @csrf
            @include('front.partials.auth-field', ['name' => 'name', 'label' => __('front.your_name'), 'autocomplete' => 'name', 'autofocus' => true])
            @include('front.partials.auth-field', ['name' => 'email', 'type' => 'email', 'label' => __('front.your_email'), 'autocomplete' => 'username'])
            @include('front.partials.auth-field', ['name' => 'password', 'type' => 'password', 'label' => __('front.password'), 'autocomplete' => 'new-password'])
            @include('front.partials.auth-field', ['name' => 'password_confirmation', 'type' => 'password', 'label' => __('front.confirm_password'), 'autocomplete' => 'new-password'])
            <button type="submit" class="btn btn-primary w-100 py-3">{{ __('front.register') }}</button>
            <p class="text-center mt-4 mb-0">{{ __('front.have_account') }} <a href="{{ route('login') }}">{{ __('front.nav_login') }}</a></p>
        </form>
    @endcomponent
@endsection
