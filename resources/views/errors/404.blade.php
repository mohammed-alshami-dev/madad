@extends('front.app')

@section('title', '404 | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <i class="fa fa-triangle-exclamation display-1 text-primary"></i>
                    <h1 class="display-1">404</h1>
                    <h1 class="mb-4">{{ __('front.not_found_title') }}</h1>
                    <p class="mb-4">{{ __('front.not_found_text') }}</p>
                    <a class="btn btn-primary py-3 px-4 me-2" href="{{ route('front.index') }}">{{ __('front.nav_home') }}</a>
                    <a class="btn btn-secondary py-3 px-4" href="{{ route('front.donations') }}">{{ __('front.view_all_campaigns') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
