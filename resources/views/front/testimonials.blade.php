@extends('front.app')
@php $pageTitle = __('front.testimonial_title'); @endphp
@section('title', $pageTitle . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @include('front.partials.page-header', ['title' => $pageTitle, 'crumbs' => [__('front.nav_about') => route('front.about')]])
    @if ($testimonials->isEmpty())
        <div class="container py-5"><p class="text-center fs-5">{{ __('front.no_items') }}</p></div>
    @endif
    @include('front.partials.testimonials')
    @include('front.partials.newsletter')
@endsection
