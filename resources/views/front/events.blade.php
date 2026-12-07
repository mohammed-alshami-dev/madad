@extends('front.app')
@php $pageTitle = __('front.nav_events'); @endphp
@section('title', $pageTitle . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @include('front.partials.page-header', ['title' => $pageTitle])
    @if ($events->isEmpty())
        <div class="container py-5">
            <p class="text-center fs-5 mb-4">{{ __('front.no_events') }}</p>
            <div class="text-center">
                <a class="btn btn-primary py-3 px-5" href="{{ route('front.donations') }}">{{ __('front.view_all_campaigns') }}</a>
            </div>
        </div>
    @endif
    @include('front.partials.events')
    @if ($events->hasPages())
        <div class="container pb-5 d-flex justify-content-center">{{ $events->links() }}</div>
    @endif
    @include('front.partials.newsletter')
@endsection
