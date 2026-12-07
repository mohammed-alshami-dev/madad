@extends('front.app')
@section('title', config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')) . ' | ' . __('front.slogan'))
@section('content')
    <!-- Carousel Start -->
    <div class="container-fluid p-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="owl-carousel header-carousel py-5">
            @forelse ($sliders as $slider)
                <div class="container py-5">
                    <div class="row g-5 align-items-center">
                        <div class="col-lg-6">
                            <div class="carousel-text">
                                <h1 class="display-2 mb-3">{{ $slider->title_trans }}</h1>
                                <p class="fs-5 mb-5">{{ $slider->content_trans }}</p>
                                <div class="d-flex mt-4">
                                    @if ($slider->tr('btn1_text'))
                                        <a class="btn btn-primary py-3 px-4 me-3"
                                            href="{{ resolve_link($slider->btn1_link, 'front.donations') }}">{{ $slider->tr('btn1_text') }}</a>
                                    @endif
                                    @if ($slider->tr('btn2_text'))
                                        <a class="btn btn-secondary py-3 px-4"
                                            href="{{ resolve_link($slider->btn2_link, 'front.about') }}">{{ $slider->tr('btn2_text') }}</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="carousel-img">
                                <img class="w-100" src="{{ asset($slider->image?->path ?? 'uploads/default/slider.png') }}"
                                    alt="{{ $slider->title_trans }}">
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="container py-5">
                    <div class="row g-5 align-items-center">
                        <div class="col-lg-6">
                            <div class="carousel-text">
                                <h1 class="display-2 mb-3">{{ __('front.slogan') }}</h1>
                                <p class="fs-5 mb-5">{{ __('front.site_description') }}</p>
                                <a class="btn btn-primary py-3 px-4" href="{{ route('front.donations') }}">{{ __('front.donate_now') }}</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="carousel-img">
                                <img class="w-100" src="{{ asset('uploads/default/slider.png') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
    <!-- Carousel End -->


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
