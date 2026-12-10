<!-- About Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="about-img">
                    <img class="img-fluid w-100" src="{{ asset(setting('about_image') ?: 'img/about.webp') }}"
                        alt="{{ setting('about_title') }}">
                </div>
            </div>
            <div class="col-lg-6">
                <h1 class="display-6 mb-4">{{ setting('about_title') }}</h1>
                <p class="mb-4">{{ setting('about_description') }}</p>
                <div class="row g-4 pt-2">
                    <div class="col-sm-6">
                        <div class="h-100">
                            <h3>{{ setting('mission_title') }}</h3>
                            <p>{{ setting('mission_content') }}</p>
                            @foreach ([1, 2, 3] as $i)
                                <p class="text-dark {{ $loop->last ? 'mb-0' : '' }}"><i
                                        class="fa fa-check text-primary me-2"></i>{{ __("front.mission_point_$i") }}</p>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="h-100 section-mint p-4 text-center">
                            <p class="fs-5 text-dark">{{ __('front.about_cta') }}</p>
                            <a class="btn btn-secondary py-2 px-4" href="{{ route('front.donations') }}">{{ __('front.donate_now') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->
