@extends('front.app')
@php $pageTitle = __('front.nav_services'); @endphp
@section('title', $pageTitle . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @include('front.partials.page-header', ['title' => $pageTitle])
    @if ($services->isEmpty())
        <div class="container py-5"><p class="text-center fs-5">{{ __('front.no_items') }}</p></div>
    @endif
    @include('front.partials.services')
    @include('front.partials.banner')
    @include('front.partials.quick-donate')
    @include('front.partials.newsletter')
@endsection
