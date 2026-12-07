@extends('front.app')
@section('title', __('front.forgot_password') . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @component('front.partials.auth-card', ['title' => __('front.forgot_password'), 'subtitle' => __('front.forgot_subtitle')])
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            @include('front.partials.auth-field', ['name' => 'email', 'type' => 'email', 'label' => __('front.your_email'), 'autocomplete' => 'username', 'autofocus' => true])
            <button type="submit" class="btn btn-primary w-100 py-3">{{ __('front.send_reset_link') }}</button>
            <p class="text-center mt-4 mb-0"><a href="{{ route('login') }}">{{ __('front.back_to_login') }}</a></p>
        </form>
    @endcomponent
@endsection
