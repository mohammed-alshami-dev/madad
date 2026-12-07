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


    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.2s">
                    <div class="about-img">
                        <img class="img-fluid w-100" src="{{ asset(setting('about_image') ?: 'img/about.jpg') }}"
                            alt="{{ setting('about_title') }}">
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-title bg-white text-start text-primary pe-3">{{ __('front.about_label') }}</p>
                    <h1 class="display-6 mb-4 wow fadeIn" data-wow-delay="0.2s">{{ setting('about_title') }}</h1>
                    <p class="mb-4 wow fadeIn" data-wow-delay="0.3s">{{ setting('about_description') }}</p>
                    <div class="row g-4 pt-2">
                        <div class="col-sm-6 wow fadeIn" data-wow-delay="0.4s">
                            <div class="h-100">
                                <h3>{{ setting('mission_title') }}</h3>
                                <p>{{ setting('mission_content') }}</p>
                                @foreach ([1, 2, 3] as $i)
                                    <p class="text-dark {{ $loop->last ? 'mb-0' : '' }}"><i
                                            class="fa fa-check text-primary me-2"></i>{{ __("front.mission_point_$i") }}</p>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-sm-6 wow fadeIn" data-wow-delay="0.5s">
                            <div class="h-100 bg-primary p-4 text-center">
                                <p class="fs-5 text-dark">{{ __('front.about_cta') }}</p>
                                <a class="btn btn-secondary py-2 px-4" href="{{ route('front.donations') }}">{{ __('front.donate_now') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    @if ($services->isNotEmpty())
        <!-- Service Start -->
        <div class="container-fluid py-5">
            <div class="container">
                <div class="row g-5">
                    <div class="col-md-12 col-lg-4 col-xl-3 wow fadeIn" data-wow-delay="0.1s">
                        <div class="service-title">
                            <h1 class="display-6 mb-4">{{ setting('service_title') }}</h1>
                            <p class="fs-5 mb-0">{{ setting('service_description') }}</p>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-8 col-xl-9">
                        <div class="row g-5">
                            @foreach ($services as $service)
                                <div class="col-sm-6 col-md-4 wow fadeIn" data-wow-delay="0.{{ $loop->iteration }}s">
                                    <div class="service-item h-100">
                                        <div class="btn-square bg-light mb-4">
                                            @if (\Illuminate\Support\Str::startsWith($service->icon, 'fa'))
                                                <i class="{{ $service->icon }} fa-2x text-secondary"></i>
                                            @else
                                                <img width="40" src="{{ asset($service->icon) }}" alt="">
                                            @endif
                                        </div>
                                        <h3>{{ $service->title_trans }}</h3>
                                        <p class="mb-2">{{ $service->content_trans }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Service End -->
    @endif


    <!-- Features Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="rounded overflow-hidden">
                        <div class="row g-0">
                            @php
                                $statItems = [
                                    ['icon' => 'fa-hand-holding-heart', 'value' => $stats['campaigns'], 'label' => __('front.stat_campaigns')],
                                    ['icon' => 'fa-dollar-sign', 'value' => $stats['raised'], 'label' => __('front.stat_raised')],
                                    ['icon' => 'fa-circle-check', 'value' => $stats['donations'], 'label' => __('front.stat_donations')],
                                    ['icon' => 'fa-users', 'value' => $stats['donors'], 'label' => __('front.stat_donors')],
                                ];
                            @endphp
                            @foreach ($statItems as $item)
                                @php $dark = in_array($loop->iteration, [2, 3]); @endphp
                                <div class="col-sm-6 wow fadeIn" data-wow-delay="0.{{ $loop->iteration * 2 - 1 }}s">
                                    <div class="text-center py-5 px-4 h-100 {{ $dark ? 'bg-secondary' : 'bg-primary' }}">
                                        <i class="fa {{ $item['icon'] }} fa-3x {{ $dark ? 'text-primary' : 'text-secondary' }} mb-3"></i>
                                        <h1 class="display-5 mb-0 {{ $dark ? 'text-white' : '' }}" data-toggle="counter-up">
                                            {{ number_format($item['value']) }}</h1>
                                        <span class="{{ $dark ? 'text-white' : 'text-dark' }}">{{ $item['label'] }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-title bg-white text-start text-primary pe-3">{{ __('front.feature_label') }}</p>
                    <h1 class="display-6 mb-4 wow fadeIn" data-wow-delay="0.2s">{{ setting('feature_title') }}</h1>
                    <p class="mb-4 wow fadeIn" data-wow-delay="0.3s">{{ setting('feature_description') }}</p>
                    @foreach ([1, 2, 3] as $i)
                        <p class="text-dark wow fadeIn" data-wow-delay="0.{{ $i + 3 }}s"><i
                                class="fa fa-check text-primary me-2"></i>{{ __("front.feature_point_$i") }}</p>
                    @endforeach
                    <div class="d-flex mt-4 wow fadeIn" data-wow-delay="0.7s">
                        <a class="btn btn-primary py-3 px-4 me-3" href="{{ route('front.donations') }}">{{ __('front.donate_now') }}</a>
                        @guest
                            <a class="btn btn-secondary py-3 px-4" href="{{ route('register') }}">{{ __('front.join_us') }}</a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features End -->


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


    <!-- Banner Start -->
    <div class="container-fluid banner py-5">
        <div class="container">
            <div class="banner-inner bg-light p-5 wow fadeIn" data-wow-delay="0.1s">
                <div class="row justify-content-center">
                    <div class="col-lg-8 py-5 text-center">
                        <h1 class="display-6 wow fadeIn" data-wow-delay="0.3s">{{ setting('banner_title') }}</h1>
                        <p class="fs-5 mb-4 wow fadeIn" data-wow-delay="0.5s">{{ setting('banner_description') }}</p>
                        <div class="d-flex justify-content-center wow fadeIn" data-wow-delay="0.7s">
                            <a class="btn btn-primary py-3 px-4 me-3" href="{{ route('front.donations') }}">{{ __('front.donate_now') }}</a>
                            @guest
                                <a class="btn btn-secondary py-3 px-4" href="{{ route('register') }}">{{ __('front.join_us') }}</a>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner End -->


    @if ($events->isNotEmpty())
        <!-- Event Start -->
        <div class="container-fluid py-5">
            <div class="container">
                <div class="text-center mx-auto wow fadeIn" data-wow-delay="0.1s" style="max-width: 500px;">
                    <p class="section-title bg-white text-center text-primary px-3">{{ __('front.event_label') }}</p>
                    <h1 class="display-6 mb-4">{{ setting('event_title') }}</h1>
                </div>
                <div class="row g-4">
                    @foreach ($events as $event)
                        <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.{{ $loop->iteration }}s">
                            <div class="event-item h-100 p-4">
                                <img class="img-fluid w-100 mb-4" src="{{ asset($event->image) }}" alt="{{ $event->title_trans }}">
                                <span class="h3 d-inline-block">{{ $event->title_trans }}</span>
                                <p>{{ $event->content_trans }}</p>
                                <div class="bg-light p-4">
                                    @if ($event->hour)
                                        <p class="mb-1"><i class="fa fa-clock text-primary me-2"></i><bdi>{{ \Illuminate\Support\Str::substr($event->hour, 0, 5) }}</bdi></p>
                                    @endif
                                    @if ($event->date)
                                        <p class="mb-1"><i class="fa fa-calendar-alt text-primary me-2"></i><bdi>{{ \Illuminate\Support\Carbon::parse($event->date)->format('Y-m-d') }}</bdi></p>
                                    @endif
                                    @if ($event->location)
                                        <p class="mb-0"><i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $event->location }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- Event End -->
    @endif


    @if ($allCampaigns->isNotEmpty())
        <!-- Donate Start -->
        <div class="container-fluid donate py-5" id="quick-donate">
            <div class="container">
                <div class="row g-0">
                    <div class="col-lg-7 donate-text bg-light py-5 wow fadeIn" data-wow-delay="0.1s">
                        <div class="d-flex flex-column justify-content-center h-100 p-5 wow fadeIn" data-wow-delay="0.3s">
                            <h1 class="display-6 mb-4">{{ setting('donate_title') }}</h1>
                            <p class="fs-5 mb-0">{{ setting('donate_description') }}</p>
                        </div>
                    </div>
                    <div class="col-lg-5 donate-form bg-primary py-5 text-center wow fadeIn" data-wow-delay="0.5s">
                        <div class="h-100 p-5">
                            <form action="{{ route('front.donate_process') }}" method="POST">
                                @csrf
                                <input type="hidden" name="payment_gateway" value="stripe">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <select class="form-select" id="quick_campaign" name="campaign_id" required>
                                                @foreach ($allCampaigns as $item)
                                                    <option value="{{ $item->id }}">{{ $item->title_trans }}</option>
                                                @endforeach
                                            </select>
                                            <label for="quick_campaign">{{ __('front.choose_campaign') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="btn-group" role="group" dir="ltr">
                                            @foreach ([10, 25, 50, 100, 250] as $amount)
                                                <input type="radio" class="btn-check" name="fixed_amount" id="quick_amount{{ $amount }}"
                                                    value="{{ $amount }}" autocomplete="off" @checked($loop->iteration === 2)>
                                                <label class="btn btn-light" for="quick_amount{{ $amount }}">${{ $amount }}</label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="number" min="1" step="1" name="custom_amount" class="form-control"
                                                id="quick_custom_amount" placeholder="{{ __('front.custom_amount') }}">
                                            <label for="quick_custom_amount">{{ __('front.custom_amount') }}</label>
                                        </div>
                                    </div>
                                    @auth
                                        <div class="col-12 text-start">
                                            <label><input type="checkbox" name="anonymous" value="1" class="me-2">{{ __('front.anonymous_donation') }}</label>
                                        </div>
                                    @endauth
                                    <div class="col-12">
                                        <button class="btn btn-secondary py-3 w-100" type="submit">{{ __('front.donate_now') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Donate End -->
    @endif


    @if ($teams->isNotEmpty())
        <!-- Team Start -->
        <div class="container-fluid py-5">
            <div class="container">
                <div class="text-center mx-auto wow fadeIn" data-wow-delay="0.1s" style="max-width: 500px;">
                    <p class="section-title bg-white text-center text-primary px-3">{{ __('front.team_label') }}</p>
                    <h1 class="display-6 mb-4">{{ setting('team_title') }}</h1>
                </div>
                <div class="row g-4">
                    @foreach ($teams as $team)
                        <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.{{ $loop->iteration }}s">
                            <div class="team-item d-flex h-100 p-4">
                                <div class="team-detail pe-4">
                                    <img class="img-fluid mb-4" src="{{ asset($team->image) }}" alt="{{ $team->title_trans }}">
                                    <h3>{{ $team->title_trans }}</h3>
                                    <span>{{ $team->tr('position') }}</span>
                                </div>
                                @php
                                    $socials = array_filter([
                                        'fab fa-facebook-f' => $team->facebook,
                                        'fab fa-x-twitter' => $team->x,
                                        'fab fa-instagram' => $team->instagram,
                                        'fab fa-linkedin-in' => $team->linkedIn,
                                        'fab fa-youtube' => $team->youTube,
                                    ]);
                                @endphp
                                @if ($socials)
                                    <div class="team-social bg-light d-flex flex-column justify-content-center flex-shrink-0 p-4">
                                        @foreach ($socials as $icon => $url)
                                            <a class="btn btn-square btn-primary my-2" href="{{ $url }}" target="_blank" rel="noopener"><i class="{{ $icon }}"></i></a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- Team End -->
    @endif


    @if ($testimonials->isNotEmpty())
        <!-- Testimonial Start -->
        <div class="container-fluid py-5">
            <div class="container">
                <div class="row g-5">
                    <div class="col-md-12 col-lg-4 col-xl-3 wow fadeIn" data-wow-delay="0.1s">
                        <div class="testimonial-title">
                            <h1 class="display-6 mb-4">{{ setting('testimonial_title') }}</h1>
                            <p class="fs-5 mb-0">{{ setting('testimonial_description') }}</p>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-8 col-xl-9">
                        <div class="owl-carousel testimonial-carousel wow fadeIn" data-wow-delay="0.3s">
                            @foreach ($testimonials as $testimonial)
                                <div class="testimonial-item">
                                    <div class="row g-5 align-items-center">
                                        <div class="col-md-6">
                                            <div class="testimonial-img">
                                                <img class="img-fluid" src="{{ asset($testimonial->image) }}" alt="{{ $testimonial->title_trans }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="testimonial-text pb-5 pb-md-0">
                                                @if ($testimonial->rate)
                                                    <div class="mb-2">
                                                        @for ($i = 0; $i < min(5, (int) $testimonial->rate); $i++)
                                                            <i class="fa fa-star text-primary"></i>
                                                        @endfor
                                                    </div>
                                                @endif
                                                <p class="fs-5">{{ $testimonial->review }}</p>
                                                <div class="d-flex align-items-center">
                                                    <div class="btn-lg-square bg-light text-secondary flex-shrink-0">
                                                        <i class="fa fa-quote-right fa-2x"></i>
                                                    </div>
                                                    <div class="ps-3">
                                                        <h5 class="mb-0">{{ $testimonial->title_trans }}</h5>
                                                        <span>{{ $testimonial->tr('position') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->
    @endif


    @include('front.partials.newsletter')
@endsection
