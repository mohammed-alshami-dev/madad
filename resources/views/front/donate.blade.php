@extends('front.app')
@php $pageTitle = $campaign->title_trans; @endphp
@section('title', $pageTitle . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @include('front.partials.page-header', [
        'title' => $pageTitle,
        'crumbs' => [__('front.nav_campaigns') => route('front.donations')],
    ])

    @php
        $remaining = max(0, $campaign->goal - $campaign->raised);
        $donationCount = $campaign->donations->where('status', 'completed')->count();
        $photos = collect([$campaign->image])->filter()->merge($campaign->gallery);
        $shareUrl = urlencode(url()->current());
        $shareText = urlencode($campaign->title_trans);
    @endphp

    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5">
                <!-- Campaign details -->
                <div class="col-lg-7 wow fadeIn" data-wow-delay="0.1s">
                    <div class="position-relative mb-4">
                        <img class="img-fluid w-100 campaign-img" id="campaign-main-img"
                            src="{{ asset($campaign->image?->path ?? 'uploads/default/slider.png') }}"
                            alt="{{ $campaign->title_trans }}">
                        @if ($campaign->category->exists)
                            <span class="btn btn-sm btn-secondary px-3 position-absolute top-0 end-0">{{ $campaign->category->title_trans }}</span>
                        @endif
                    </div>

                    @if ($photos->count() > 1)
                        <div class="row g-2 mb-4 campaign-thumbs">
                            @foreach ($photos as $photo)
                                <div class="col-3">
                                    <button type="button" class="p-0 border-0 bg-transparent w-100" data-src="{{ asset($photo->path) }}"
                                        aria-label="{{ __('front.campaign_gallery') }} {{ $loop->iteration }}">
                                        <img class="img-fluid w-100 campaign-img {{ $loop->first ? 'active' : '' }}" src="{{ asset($photo->path) }}" alt="" loading="lazy">
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <p class="section-title bg-white text-start text-primary pe-3">{{ __('front.campaign_about') }}</p>
                    <div class="fs-5 mb-4 campaign-content">{!! nl2br(e($campaign->content_trans)) !!}</div>

                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="fw-bold me-2">{{ __('front.share_campaign') }}:</span>
                        <a class="btn btn-square btn-primary" target="_blank" rel="noopener" aria-label="WhatsApp"
                            href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}"><i class="fab fa-whatsapp"></i></a>
                        <a class="btn btn-square btn-primary" target="_blank" rel="noopener" aria-label="Facebook"
                            href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square btn-primary" target="_blank" rel="noopener" aria-label="X"
                            href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}"><i class="fab fa-x-twitter"></i></a>
                        <a class="btn btn-square btn-primary" target="_blank" rel="noopener" aria-label="Telegram"
                            href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareText }}"><i class="fab fa-telegram-plane"></i></a>
                    </div>
                </div>

                <!-- Progress + donate form -->
                <div class="col-lg-5 wow fadeIn" data-wow-delay="0.3s">
                    <div class="campaign-sidebar">
                        <div class="bg-light p-4 mb-4">
                            <h5 class="mb-3">{{ __('front.campaign_progress') }}</h5>
                            <div class="d-flex justify-content-between align-items-end mb-2">
                                <div>
                                    <small class="d-block text-muted">{{ __('front.raised') }}</small>
                                    <span class="h4 mb-0 text-secondary"><bdi>{{ money($campaign->raised) }}</bdi></span>
                                </div>
                                <div class="text-end">
                                    <small class="d-block text-muted">{{ __('front.goal') }}</small>
                                    <span class="h5 mb-0"><bdi>{{ money($campaign->goal) }}</bdi></span>
                                </div>
                            </div>
                            <div class="progress campaign-progress mb-3" role="progressbar" aria-label="{{ __('front.campaign_progress') }}"
                                aria-valuenow="{{ $campaign->progress }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-secondary" style="width: {{ max($campaign->progress, 1) }}%"></div>
                            </div>
                            <div class="row text-center g-0">
                                <div class="col-4"><strong class="d-block"><bdi>{{ $campaign->progress }}%</bdi></strong><small>{{ __('front.campaign_progress') }}</small></div>
                                <div class="col-4"><strong class="d-block">{{ number_format($donationCount) }}</strong><small>{{ __('front.campaign_donations_count') }}</small></div>
                                <div class="col-4"><strong class="d-block"><bdi>{{ money($remaining) }}</bdi></strong><small>{{ __('front.campaign_remaining') }}</small></div>
                            </div>
                            @if ($remaining <= 0)
                                <div class="alert alert-success mt-3 mb-0">{{ __('front.campaign_reached') }}</div>
                            @endif
                        </div>

                        <div class="bg-primary p-4 p-md-5 text-center" id="donate-form">
                            <h4 class="mb-4">{{ __('front.donate_to_campaign') }}</h4>
                            <form action="{{ route('front.donate_process') }}" method="POST">
                                @csrf
                                <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                                <input type="hidden" name="payment_gateway" value="stripe">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="amount-options" dir="ltr">
                                            @foreach ([10, 25, 50, 100, 250] as $amount)
                                                <input type="radio" class="btn-check" name="fixed_amount" id="fixed_amount{{ $amount }}"
                                                    value="{{ $amount }}" autocomplete="off"
                                                    @checked(old('fixed_amount', old('custom_amount') ? null : 25) == $amount)>
                                                <label class="btn btn-light" for="fixed_amount{{ $amount }}">${{ $amount }}</label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="number" min="1" max="100000" step="1" name="custom_amount" class="form-control" id="custom_amount"
                                                placeholder="{{ __('front.custom_amount') }}" value="{{ old('custom_amount') }}">
                                            <label for="custom_amount">{{ __('front.custom_amount') }} ($)</label>
                                        </div>
                                    </div>
                                    @auth
                                        <div class="col-12 text-start">
                                            <label><input type="checkbox" name="anonymous" value="1" class="me-2" @checked(old('anonymous'))>{{ __('front.anonymous_donation') }}</label>
                                        </div>
                                    @endauth
                                    @if ($errors->any())
                                        <div class="col-12">
                                            <div class="alert alert-danger mb-0 text-start">
                                                @foreach ($errors->all() as $error)
                                                    <div>{{ $error }}</div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-12">
                                        <button class="btn btn-secondary py-3 w-100" type="submit">
                                            <i class="fa fa-hand-holding-heart me-2"></i>{{ __('front.donate_now') }}
                                        </button>
                                        <small class="d-block mt-3 text-dark"><i class="fa fa-lock me-1"></i>{{ __('front.secure_payment_note') }}</small>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($otherCampaigns->isNotEmpty())
        <div class="container-fluid py-5 bg-light">
            <div class="container">
                <div class="text-center mx-auto wow fadeIn" data-wow-delay="0.1s" style="max-width: 600px;">
                    <p class="section-title bg-light text-center text-primary px-3">{{ __('front.donation_label') }}</p>
                    <h2 class="display-6 mb-4">{{ __('front.other_campaigns') }}</h2>
                </div>
                <div class="row g-4">
                    @foreach ($otherCampaigns as $item)
                        <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.{{ $loop->iteration }}s">
                            @include('front.partials.campaign-card', ['campaign' => $item])
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @include('front.partials.newsletter')
@endsection

@section('js')
    <script>
        (function () {
            const main = document.getElementById('campaign-main-img');
            document.querySelectorAll('.campaign-thumbs button').forEach(btn => {
                btn.addEventListener('click', () => {
                    main.src = btn.dataset.src;
                    document.querySelectorAll('.campaign-thumbs img').forEach(img => img.classList.remove('active'));
                    btn.querySelector('img').classList.add('active');
                });
            });
        })();
    </script>
@endsection
