@props(['slider' => null, 'index' => 1, 'count' => 1])
{{-- One hero slide: words on one side, a photo in an arch on the other. --}}
@php
    $title = $slider?->title_trans ?? __('front.slogan');
    $text = $slider?->content_trans ?? __('front.site_description');
    $heading = $index === 1 ? 'h1' : 'h2';
@endphp
<div class="hero-slide" role="group" aria-roledescription="slide" aria-label="{{ $index }} / {{ $count }}">
    <div class="container hero-grid">
        <div class="hero-text">
            <{{ $heading }} class="hero-title">{{ $title }}</{{ $heading }}>
            <p class="hero-lead">{{ $text }}</p>
            <div class="hero-actions">
                @if (! $slider || $slider->tr('btn1_text'))
                    <a class="btn btn-primary btn-lg"
                        href="{{ $slider ? resolve_link($slider->btn1_link, 'front.donations') : route('front.donations') }}"><i
                            class="fa fa-heart me-2" aria-hidden="true"></i>{{ $slider ? $slider->tr('btn1_text') : __('front.donate_now') }}</a>
                @endif
                @if ($slider?->tr('btn2_text'))
                    <a class="btn btn-hero-ghost btn-lg"
                        href="{{ resolve_link($slider->btn2_link, 'front.about') }}">{{ $slider->tr('btn2_text') }}</a>
                @endif
            </div>
        </div>
        <div class="hero-photo" aria-hidden="true">
            <img src="{{ asset($slider?->image?->path ?? 'uploads/default/slider.webp') }}" alt=""
                @if ($index === 1) fetchpriority="high" @else loading="lazy" @endif>
        </div>
    </div>
</div>
