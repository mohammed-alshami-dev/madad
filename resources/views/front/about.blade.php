@extends('front.app')
@php $pageTitle = __('front.nav_about'); @endphp
@section('title', $pageTitle . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @include('front.partials.page-header', ['title' => $pageTitle])
    @include('front.partials.about')
    @include('front.partials.features')
    @include('front.partials.team')
    @include('front.partials.testimonials')
    @include('front.partials.newsletter')
@endsection
