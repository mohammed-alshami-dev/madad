@extends('front.app')
@section('title', __('front.photo_credits'))
@section('content')
    <div class="container-fluid page-header py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-4">
            <h1 class="display-3 animated slideInDown">{{ __('front.photo_credits') }}</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('front.nav_home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('front.photo_credits') }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container py-5">
        <p class="fs-5 mb-5">{{ __('front.credits_intro') }}</p>
        <div class="row g-4">
            @foreach ($credits as $path => $credit)
                <div class="col-md-6 col-lg-4">
                    <div class="bg-light h-100 p-3">
                        <img class="img-fluid w-100 mb-3" src="{{ asset($path) }}" alt="" loading="lazy"
                            style="aspect-ratio: 3 / 2; object-fit: cover;">
                        <p class="mb-1 small">{{ $credit['description'] }}</p>
                        <p class="mb-1 small"><strong>{{ __('front.credits_author') }}:</strong> {{ $credit['author'] }}</p>
                        <p class="mb-0 small" dir="ltr">
                            <a href="{{ $credit['source'] }}" target="_blank" rel="noopener">Wikimedia Commons</a> ·
                            <a href="{{ $credit['license_url'] }}" target="_blank" rel="noopener">{{ $credit['license'] }}</a>
                            @if (! empty($credit['modified']))
                                · {{ __('front.credits_modified') }}
                            @endif
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
