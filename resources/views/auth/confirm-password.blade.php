@extends('front.app')
@section('title', __('front.confirm_password') . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @component('front.partials.auth-card', ['title' => __('front.confirm_password'), 'subtitle' => __('front.confirm_subtitle')])
        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
            @include('front.partials.auth-field', ['name' => 'password', 'type' => 'password', 'label' => __('front.password'), 'autocomplete' => 'current-password', 'autofocus' => true])
            <button type="submit" class="btn btn-primary w-100 py-3">{{ __('front.confirm') }}</button>
        </form>
    @endcomponent
@endsection
