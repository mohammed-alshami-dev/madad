@extends('front.app')
@php $pageTitle = $campaign->title_trans; @endphp
@section('title', $pageTitle . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @include('front.partials.page-header', [
        'title' => $pageTitle,
        'crumbs' => [__('front.nav_campaigns') => route('front.donations')],
    ])

    <div class="campaign-page">
        <div class="container">
            <div class="row gx-lg-5 gy-5">
                <article class="col-lg-7 order-2 order-lg-1">
                    <x-campaign.gallery :campaign="$campaign" />
                    <h2 class="campaign-story-title">{{ __('front.campaign_about') }}</h2>
                    <div class="campaign-content">{!! nl2br(e($campaign->content_trans)) !!}</div>
                    <x-campaign.share :campaign="$campaign" />
                </article>

                <aside class="col-lg-5 order-1 order-lg-2">
                    <div class="donate-panel">
                        <x-campaign.progress :campaign="$campaign" />
                        <x-campaign.impact :campaign="$campaign" />
                        <x-campaign.donate-form :campaign="$campaign" />
                    </div>
                </aside>
            </div>
        </div>
    </div>

    @if ($otherCampaigns->isNotEmpty())
        <section class="other-campaigns">
            <div class="container">
                <h2 class="other-campaigns-title">{{ __('front.other_campaigns') }}</h2>
                <div class="row g-4">
                    @foreach ($otherCampaigns as $item)
                        <div class="col-md-6 col-lg-4">
                            @include('front.partials.campaign-card', ['campaign' => $item])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('front.partials.newsletter')
@endsection

@section('js')
    <script src="{{ asset('js/campaign-gallery.js') }}"></script>
@endsection
