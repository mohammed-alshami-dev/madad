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

    <!-- Fonts are self-hosted: see public/css/madad/tokens.css -->
    <link rel="preload" href="{{ asset('fonts/fraunces-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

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
    @foreach (config('madad_assets.css') as $file)
        <link href="{{ asset('css/madad/' . $file . '.css') }}?v={{ filemtime(public_path('css/madad/' . $file . '.css')) }}" rel="stylesheet">
    @endforeach
    @yield('css')

    <!-- Scripts live in <head> so Turbo keeps them across page changes; page setup runs on turbo:load -->
    <meta name="view-transition" content="same-origin">
    <script src="https://code.jquery.com/jquery-3.4.1.min.js" defer data-turbo-track="reload"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js" defer data-turbo-track="reload"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}" defer data-turbo-track="reload"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}" defer data-turbo-track="reload"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}" defer data-turbo-track="reload"></script>
    <script src="{{ asset('lib/counterup/counterup.min.js') }}" defer data-turbo-track="reload"></script>
    @foreach (config('madad_assets.js') as $file)
        <script src="{{ asset('js/' . $file . '.js') }}?v={{ filemtime(public_path('js/' . $file . '.js')) }}" defer data-turbo-track="reload"></script>
    @endforeach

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
        $socialNames = ['fab fa-facebook-f' => 'Facebook', 'fab fa-x-twitter' => 'X', 'fab fa-instagram' => 'Instagram', 'fab fa-youtube' => 'YouTube'];
    @endphp

    @include('front.partials.header')

    <main id="main">

    @yield('content')
    </main>

    @include('front.partials.footer')


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top" aria-label="Back to top"><i class="bi bi-arrow-up"></i></a>

</body>

</html>
