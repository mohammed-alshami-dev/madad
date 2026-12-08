<!-- Banner Start -->
<div class="container-fluid banner py-5">
    <div class="container">
        <div class="banner-inner bg-light p-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 py-5 text-center">
                    <h1 class="display-6">{{ setting('banner_title') }}</h1>
                    <p class="fs-5 mb-4">{{ setting('banner_description') }}</p>
                    <div class="d-flex justify-content-center">
                        <a class="btn btn-primary py-3 px-4 me-3" href="{{ route('front.donations') }}">{{ __('front.donate_now') }}</a>
                        @guest
                            <a class="btn btn-secondary py-3 px-4" href="{{ route('register') }}" data-turbo="false">{{ __('front.join_us') }}</a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Banner End -->
