@extends('front.app')
@php $pageTitle = __('front.feature_label'); @endphp
@section('title', $pageTitle . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @include('front.partials.page-header', ['title' => $pageTitle, 'crumbs' => [__('front.nav_about') => route('front.about')]])
    @include('front.partials.features')
    @include('front.partials.quick-donate')
    @include('front.partials.newsletter')
@endsection
