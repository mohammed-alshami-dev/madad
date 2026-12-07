<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <title>@yield('title', app()->getLocale() === 'ar' ? config('app.name_ar') : config('app.name'))</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Gaza, donation, Madad, مدد, غزة, تبرع" name="keywords">
    <meta content="{{ __('front.site_description') }}" name="description">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link href="{{ asset('favicon.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@600;700&family=Open+Sans&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/madad.css') }}" rel="stylesheet">
    @yield('css')

    @if (app()->getLocale() == 'ar')
        <style>
            body {
                direction: rtl;
                text-align: right;
            }

            .text-primary {
                text-align: right;
            }

            .ms-auto {
                margin-right: auto !important;
            }

            .me-auto {
                margin-left: auto !important;
            }

            .breadcrumb-item+.breadcrumb-item::before {
                float: right;
                padding-left: .5rem;
            }
        </style>
    @endif

</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->

    @php
        $siteName = app()->getLocale() === 'ar' ? config('app.name_ar') : config('app.name');
        $phone = setting('call_us');
        $email = setting('email') ?: setting('mail_us');
        $address = setting('address');
        $socialLinks = array_filter([
            'fab fa-facebook-f' => setting('facebook'),
            'fab fa-x-twitter' => setting('twitter'),
            'fab fa-instagram' => setting('instagram'),
            'fab fa-youtube' => setting('youtube'),
        ]);
    @endphp

    <!-- Topbar Start -->
    <div class="container-fluid bg-secondary top-bar wow fadeIn" data-wow-delay="0.1s">
        <div class="row align-items-center h-100">
            <div class="col-lg-4 text-center text-lg-start">
                <a href="{{ route('front.index') }}" class="d-inline-flex align-items-center">
                    @if (setting('site_logo'))
                        <img height="60" src="{{ asset(setting('site_logo')) }}" alt="{{ $siteName }}">
                    @else
                        <h1 class="display-5 text-primary m-0">{{ $siteName }}</h1>
                    @endif
                </a>
            </div>
            <div class="col-lg-8 d-none d-lg-block">
                <div class="row justify-content-end">
                    @if ($phone)
                        <div class="col-lg-4">
                            <div class="d-flex justify-content-end">
                                <div class="flex-shrink-0 btn-square bg-primary">
                                    <i class="fa fa-phone-alt text-dark"></i>
                                </div>
                                <div class="ms-2">
                                    <h6 class="text-primary mb-0">{{ __('front.call_us_label') }}</h6>
                                    <a class="text-white" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><bdi>{{ $phone }}</bdi></a>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if ($email)
                        <div class="col-lg-4">
                            <div class="d-flex justify-content-end">
                                <div class="flex-shrink-0 btn-square bg-primary">
                                    <i class="fa fa-envelope-open text-dark"></i>
                                </div>
                                <div class="ms-2">
                                    <h6 class="text-primary mb-0">{{ __('front.mail_us_label') }}</h6>
                                    <a class="text-white" href="mailto:{{ $email }}">{{ $email }}</a>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="col-lg-4">
                        <div class="d-flex justify-content-end">
                            <div class="flex-shrink-0 btn-square bg-primary">
                                <i class="fa fa-map-marker-alt text-dark"></i>
                            </div>
                            <div class="ms-2">
                                <h6 class="text-primary mb-0">{{ __('front.address_label') }}</h6>
                                <span class="text-white">{{ $address }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid bg-secondary px-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="nav-bar">
            <nav class="navbar navbar-expand-lg bg-primary navbar-dark px-4 py-lg-0">
                <h4 class="d-lg-none m-0">{{ __('front.nav_menu') }}</h4>
                <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse" aria-label="{{ __('front.nav_menu') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav">
                        @foreach ([
                            'front.index' => 'nav_home',
                            'front.about' => 'nav_about',
                            'front.services' => 'nav_services',
                            'front.donations' => 'nav_campaigns',
                            'front.events' => 'nav_events',
                            'front.contact' => 'nav_contact',
                        ] as $routeName => $label)
                            <a href="{{ route($routeName) }}"
                                class="nav-item nav-link {{ request()->routeIs($routeName) ? 'active' : '' }}">{{ __("front.$label") }}</a>
                        @endforeach

                        @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                            @if ($localeCode !== app()->getLocale())
                                <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                                    hreflang="{{ $localeCode }}" class="nav-item nav-link"><i
                                        class="fa fa-globe me-1"></i>{{ $properties['native'] }}</a>
                            @endif
                        @endforeach

                        @auth
                            @if (auth()->user()->type === 'admin')
                                <a href="{{ route('dashboard') }}" class="nav-item nav-link">{{ __('front.nav_dashboard') }}</a>
                            @endif
                            <a href="{{ route('front.account') }}"
                                class="nav-item nav-link {{ request()->routeIs('front.account') ? 'active' : '' }}">{{ __('front.nav_account') }}</a>
                            <form method="POST" action="{{ route('logout') }}" class="d-flex">
                                @csrf
                                <button type="submit" class="nav-item nav-link btn btn-link border-0">{{ __('front.nav_logout') }}</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="nav-item nav-link">{{ __('front.nav_login') }}</a>
                        @endauth
                    </div>
                    @if ($socialLinks)
                        <div class="d-none d-lg-flex ms-auto">
                            @foreach ($socialLinks as $icon => $url)
                                <a class="btn btn-square btn-dark ms-2" href="{{ $url }}" target="_blank" rel="noopener"><i class="{{ $icon }}"></i></a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    @yield('content')

    <!-- Footer Start -->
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
                                <a class="btn btn-square btn-primary me-2" href="{{ $url }}" target="_blank" rel="noopener"><i class="{{ $icon }}"></i></a>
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
            <div class="row">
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
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top" aria-label="Back to top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('lib/counterup/counterup.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('js/main.js') }}"></script>
    <script>
        // Amount pickers: typing a custom amount clears the preset buttons, and picking a preset clears the custom field.
        document.querySelectorAll('form').forEach(form => {
            const custom = form.querySelector('[name=custom_amount]');
            const fixed = form.querySelectorAll('[name=fixed_amount]');
            if (!custom || !fixed.length) return;
            custom.addEventListener('input', () => fixed.forEach(el => { el.checked = custom.value !== '' && el.value === custom.value; }));
            fixed.forEach(el => el.addEventListener('change', () => { custom.value = ''; }));
        });
    </script>
    @yield('js')
</body>

</html>
