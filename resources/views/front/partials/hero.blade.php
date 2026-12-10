{{-- Home hero: slides (photo + words) that change by themselves every few seconds. Needs $sliders. --}}
@php
    $slides = $sliders->isNotEmpty() ? $sliders : collect([null]);
@endphp
<section class="hero" aria-roledescription="carousel" aria-label="{{ __('front.hero_label') }}"
    data-prev="{{ __('front.carousel_prev') }}" data-next="{{ __('front.carousel_next') }}">
    <div class="hero-stage">
        <div class="owl-carousel hero-carousel">
            @foreach ($slides as $slider)
                <x-hero.slide :slider="$slider" :index="$loop->iteration" :count="$loop->count" />
            @endforeach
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
