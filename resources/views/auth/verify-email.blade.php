@extends('front.app')
@section('title', __('front.verify_title') . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @component('front.partials.auth-card', ['title' => __('front.verify_title'), 'subtitle' => __('front.verify_notice')])
        @if (session('status') === 'verification-link-sent')
            <div class="alert alert-success">{{ __('front.verify_sent') }}</div>
        @endif
        <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-primary w-100 py-3">{{ __('front.verify_resend') }}</button>
        </form>
        <div class="d-flex justify-content-between">
            <a href="{{ route('front.donations') }}">{{ __('front.view_all_campaigns') }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link p-0">{{ __('front.nav_logout') }}</button>
            </form>
        </div>
    @endcomponent
@endsection
