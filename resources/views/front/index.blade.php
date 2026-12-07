@extends('front.app')
@section('title', config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')) . ' | ' . __('front.slogan'))
@section('content')
    <!-- Hero Start -->
    @php
        $slides = $sliders->isNotEmpty() ? $sliders : collect([null]);
    @endphp
    <section class="hero" aria-roledescription="carousel" aria-label="{{ __('front.hero_label') }}"
        data-prev="{{ __('front.carousel_prev') }}" data-next="{{ __('front.carousel_next') }}">
        <div class="owl-carousel hero-carousel">
            @foreach ($slides as $slider)
                @php
                    $title = $slider?->title_trans ?? __('front.slogan');
                    $text = $slider?->content_trans ?? __('front.site_description');
                    $heading = $loop->first ? 'h1' : 'h2';
                @endphp
                <div class="hero-slide" role="group" aria-roledescription="slide"
                    aria-label="{{ $loop->iteration }} / {{ $loop->count }}">
                    <img class="hero-bg" src="{{ asset($slider?->image?->path ?? 'uploads/default/slider.png') }}" alt=""
                        @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                    <div class="container hero-content">
                        <div class="hero-text">
                            <span class="hero-eyebrow"><i class="fa fa-hand-holding-heart" aria-hidden="true"></i>{{ __('front.hero_eyebrow') }}</span>
                            <{{ $heading }} class="hero-title">{{ $title }}</{{ $heading }}>
                            <p class="hero-lead">{{ $text }}</p>
                            <div class="hero-actions">
                                @if (! $slider || $slider->tr('btn1_text'))
                                    <a class="btn btn-primary btn-lg"
                                        href="{{ $slider ? resolve_link($slider->btn1_link, 'front.donations') : route('front.donations') }}"><i
                                            class="fa fa-heart me-2" aria-hidden="true"></i>{{ $slider ? $slider->tr('btn1_text') : __('front.donate_now') }}</a>
                                @endif
                                @if ($slider?->tr('btn2_text'))
                                    <a class="btn btn-outline-light btn-lg"
                                        href="{{ resolve_link($slider->btn2_link, 'front.about') }}">{{ $slider->tr('btn2_text') }}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="container hero-trust-wrap">
            <ul class="hero-trust list-unstyled">
                <li><span class="hero-trust-icon"><i class="fa fa-lock" aria-hidden="true"></i></span>
                    <span><strong>{{ __('front.trust_secure_title') }}</strong>{{ __('front.trust_secure_text') }}</span></li>
                <li><span class="hero-trust-icon"><i class="fa fa-chart-simple" aria-hidden="true"></i></span>
                    <span><strong>{{ __('front.trust_progress_title') }}</strong>{{ __('front.trust_progress_text') }}</span></li>
                <li><span class="hero-trust-icon"><i class="fa fa-receipt" aria-hidden="true"></i></span>
                    <span><strong>{{ __('front.trust_account_title') }}</strong>{{ __('front.trust_account_text') }}</span></li>
            </ul>
        </div>
    </section>
    <!-- Hero End -->


    <!-- Slogan Strip Start -->
    <div class="container-fluid bg-primary mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <div class="row g-0 align-items-center">
                <div class="col-lg-9">
                    <div class="h-100 py-4 py-lg-5">
                        <h3 class="mb-1">{{ __('front.slogan') }}</h3>
                        <p class="mb-0 text-dark">{{ __('front.strip_text') }}</p>
                    </div>
                </div>
                <div class="col-lg-3 pb-4 pb-lg-0 text-lg-end">
                    <a class="btn btn-secondary py-3 px-4" href="{{ route('front.donations') }}">{{ __('front.view_all_campaigns') }}</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Slogan Strip End -->


    @include('front.partials.about')


    @include('front.partials.services')


    @include('front.partials.features')


    <!-- Donation Start -->
    <div class="container-fluid py-5" id="campaigns">
        <div class="container">
            <div class="text-center mx-auto wow fadeIn" data-wow-delay="0.1s" style="max-width: 600px;">
                <p class="section-title bg-white text-center text-primary px-3">{{ __('front.donation_label') }}</p>
                <h1 class="display-6 mb-4">{{ setting('donation_title') }}</h1>
            </div>
            <div class="row g-4">
                @forelse ($campaigns as $campaign)
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.{{ $loop->iteration }}s">
                        @include('front.partials.campaign-card', ['campaign' => $campaign])
                    </div>
                @empty
                    <p class="text-center fs-5">{{ __('front.no_campaigns') }}</p>
                @endforelse
            </div>
            @if ($campaigns->isNotEmpty())
                <div class="text-center mt-5">
                    <a class="btn btn-secondary py-3 px-5" href="{{ route('front.donations') }}">{{ __('front.view_all_campaigns') }}</a>
                </div>
            @endif
        </div>
    </div>
    <!-- Donation End -->


    @include('front.partials.banner')


    @include('front.partials.events')


    @include('front.partials.quick-donate')


    @include('front.partials.team')


    @include('front.partials.testimonials')


    @include('front.partials.newsletter')
@endsection
