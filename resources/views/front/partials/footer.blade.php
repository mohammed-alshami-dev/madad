{{-- Site footer. Needs $siteName, $phone, $email, $address, $socialLinks, $socialNames, $images. --}}
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <div class="row g-5 py-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">{{ __('front.footer_contact') }}</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>{{ $address }}</p>
                    @if ($phone)
                        <p class="mb-2"><i class="fa fa-phone-alt me-3"></i><a class="text-reset" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><bdi>{{ $phone }}</bdi></a></p>
                    @endif
                    @if ($email)
                        <p class="mb-2"><i class="fa fa-envelope me-3"></i><a class="text-reset" href="mailto:{{ $email }}">{{ $email }}</a></p>
                    @endif
                    @if ($socialLinks)
                        <div class="d-flex pt-3">
                            @foreach ($socialLinks as $icon => $url)
                                <a class="btn btn-square btn-primary me-2" href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $socialNames[$icon] }}"><i class="{{ $icon }}" aria-hidden="true"></i></a>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">{{ __('front.footer_links') }}</h4>
                    <a class="btn btn-link" href="{{ route('front.about') }}">{{ __('front.nav_about') }}</a>
                    <a class="btn btn-link" href="{{ route('front.services') }}">{{ __('front.nav_services') }}</a>
                    <a class="btn btn-link" href="{{ route('front.donations') }}">{{ __('front.nav_campaigns') }}</a>
                    <a class="btn btn-link" href="{{ route('front.events') }}">{{ __('front.nav_events') }}</a>
                    <a class="btn btn-link" href="{{ route('front.contact') }}">{{ __('front.nav_contact') }}</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">{{ __('front.footer_campaigns') }}</h4>
                    @foreach (\App\Models\Campaign::where('status', 'active')->latest()->take(5)->get(['id', 'title']) as $footerCampaign)
                        <a class="btn btn-link" href="{{ route('front.donate', $footerCampaign->id) }}">{{ $footerCampaign->title_trans }}</a>
                    @endforeach
                </div>

                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">{{ __('front.footer_gallery') }}</h4>
                    <div class="row g-2">
                        @foreach ($images as $image)
                            <div class="col-4">
                                <img class="img-fluid w-100" src="{{ asset($image->path) }}" alt="" loading="lazy"
                                    style="aspect-ratio: 1; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright pt-5">
            <div class="container"><div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <bdi>{{ date('Y') }}</bdi> <a class="fw-semi-bold" href="{{ route('front.index') }}">{{ $siteName }}</a>.
                    {{ __('front.rights') }}
                    <a class="ms-2" href="{{ route('front.credits') }}">{{ __('front.photo_credits') }}</a>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                    Designed By <a class="fw-semi-bold" href="https://htmlcodex.com">HTML Codex</a>.
                    Distributed by <a class="fw-semi-bold" href="https://themewagon.com">ThemeWagon</a>
                </div>
            </div></div>
        </div>
    </div>
