{{-- Home hero: fixed words and buttons on one side, photos that change by themselves on the other. Needs $sliders. --}}
@php
    $slides = $sliders->isNotEmpty() ? $sliders : collect([null]);
    $first = $slides->first();
    $title = $first?->title_trans ?? __('front.slogan');
    $text = $first?->content_trans ?? __('front.site_description');
@endphp
<section class="hero" aria-roledescription="carousel" aria-label="{{ __('front.hero_label') }}"
    data-prev="{{ __('front.carousel_prev') }}" data-next="{{ __('front.carousel_next') }}">
    <div class="hero-stage">
        <div class="owl-carousel hero-carousel">
            @foreach ($slides as $slider)
                <x-hero.slide :slider="$slider" :index="$loop->iteration" :count="$loop->count" />
            @endforeach
        </div>

        <div class="container hero-grid">
            <div class="hero-text">
                <h1 class="hero-title">{{ $title }}</h1>
                <p class="hero-lead">{{ $text }}</p>
                <div class="hero-actions">
                    <a class="btn btn-primary btn-lg" href="{{ route('front.donations') }}"><i class="fa fa-heart me-2"
                            aria-hidden="true"></i>{{ __('front.donate_now') }}</a>
                    <a class="btn btn-hero-ghost btn-lg" href="{{ route('front.about') }}">{{ __('front.nav_about') }}</a>
                </div>
            </div>
        </div>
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
