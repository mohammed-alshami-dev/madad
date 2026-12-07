@extends('front.app')
@php $pageTitle = __('front.nav_campaigns'); @endphp
@section('title', $pageTitle . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @include('front.partials.page-header', ['title' => $pageTitle])

    <div class="container-fluid py-5" id="campaigns">
        <div class="container">
            <div class="text-center mx-auto mb-4 wow fadeIn" data-wow-delay="0.1s" style="max-width: 700px;">
                <p class="section-title bg-white text-center text-primary px-3">{{ __('front.donation_label') }}</p>
                <h1 class="display-6 mb-3">{{ setting('donation_title') }}</h1>
                <p class="fs-5 mb-0">{{ __('front.campaigns_intro') }}</p>
            </div>

            @if ($categories->count() > 1)
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 campaign-filter">
                    <a href="{{ route('front.donations') }}#campaigns"
                        class="btn {{ $category ? 'btn-light' : 'btn-primary' }} px-4">{{ __('front.all') }}</a>
                    @foreach ($categories as $item)
                        <a href="{{ route('front.donations', ['category' => $item->id]) }}#campaigns"
                            class="btn {{ $category?->id === $item->id ? 'btn-primary' : 'btn-light' }} px-4">{{ $item->title_trans }}</a>
                    @endforeach
                </div>
            @endif

            <div class="row g-4">
                @forelse ($campaigns as $campaign)
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.{{ $loop->iteration % 3 + 1 }}s">
                        @include('front.partials.campaign-card', ['campaign' => $campaign])
                    </div>
                @empty
                    <p class="text-center fs-5">{{ __('front.no_campaigns') }}</p>
                @endforelse
            </div>

            @if ($campaigns->hasPages())
                <div class="d-flex justify-content-center mt-5">{{ $campaigns->links() }}</div>
            @endif
        </div>
    </div>

    @include('front.partials.banner')
    @include('front.partials.newsletter')
@endsection
