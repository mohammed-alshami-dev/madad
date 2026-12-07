@extends('front.app')
@section('title', __('front.reset_password') . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @component('front.partials.auth-card', ['title' => __('front.reset_password')])
        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            @include('front.partials.auth-field', ['name' => 'email', 'type' => 'email', 'label' => __('front.your_email'), 'value' => $request->email, 'autocomplete' => 'username'])
            @include('front.partials.auth-field', ['name' => 'password', 'type' => 'password', 'label' => __('front.new_password'), 'autocomplete' => 'new-password', 'autofocus' => true])
            @include('front.partials.auth-field', ['name' => 'password_confirmation', 'type' => 'password', 'label' => __('front.confirm_password'), 'autocomplete' => 'new-password'])
            <button type="submit" class="btn btn-primary w-100 py-3">{{ __('front.reset_password') }}</button>
        </form>
    @endcomponent
@endsection
