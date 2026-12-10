@extends('front.app')
@section('title', config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')) . ' | ' . __('front.slogan'))
@section('content')
    @include('front.partials.hero')


    <!-- Slogan Strip Start -->
    <div class="container-fluid section-mint mb-5">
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
            <div class="text-center mx-auto" style="max-width: 600px;">
                <h1 class="display-6 mb-4">{{ setting('donation_title') }}</h1>
            </div>
            <div class="row g-4">
                @forelse ($campaigns as $campaign)
                    <div class="col-md-6 col-lg-4">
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
