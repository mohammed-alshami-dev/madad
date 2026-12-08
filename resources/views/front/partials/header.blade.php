{{-- Sticky header: contact strip, brand, navigation, donate button. Needs $siteName, $phone, $email, $address, $socialLinks, $socialNames. --}}
    <a class="skip-link" href="#main">{{ __('front.skip_to_content') }}</a>
    <header class="site-header sticky-top">
        <div class="header-top d-none d-lg-block">
            <div class="container d-flex align-items-center justify-content-between">
                <ul class="header-contact list-unstyled d-flex align-items-center m-0">
                    @if ($address)
                        <li><i class="fa fa-location-dot" aria-hidden="true"></i>{{ $address }}</li>
                    @endif
                    @if ($phone)
                        <li><i class="fa fa-phone" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><bdi>{{ $phone }}</bdi></a></li>
                    @endif
                    @if ($email)
                        <li><i class="fa fa-envelope" aria-hidden="true"></i><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                    @endif
                </ul>
                <div class="d-flex align-items-center header-social">
                    @foreach ($socialLinks as $icon => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $socialNames[$icon] }}"><i class="{{ $icon }}" aria-hidden="true"></i></a>
                    @endforeach
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-xl main-nav" aria-label="{{ __('front.nav_menu') }}">
            <div class="container">
                <a href="{{ route('front.index') }}" class="navbar-brand brand">
                    @if (setting('site_logo'))
                        <img height="52" src="{{ asset(setting('site_logo')) }}" alt="{{ $siteName }}">
                    @else
                        <span class="brand-mark" aria-hidden="true"><i class="fa fa-hand-holding-heart"></i></span>
                        <span class="brand-text">
                            <strong>{{ $siteName }}</strong>
                            <small>{{ __('front.brand_tagline') }}</small>
                        </span>
                    @endif
                </a>

                <div class="d-flex align-items-center gap-2 order-xl-3">
                    <a class="btn btn-primary btn-donate" href="{{ route('front.donations') }}">
                        <i class="fa fa-heart" aria-hidden="true"></i><span>{{ __('front.donate_now') }}</span>
                    </a>
                    <button type="button" class="navbar-toggler" data-bs-toggle="collapse"
                        data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                        aria-label="{{ __('front.nav_menu') }}">
                        <i class="fa fa-bars" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="collapse navbar-collapse order-xl-2" id="navbarCollapse">
                    <div class="navbar-nav mx-xl-auto">
                        @foreach ([
                            'front.index' => 'nav_home',
                            'front.about' => 'nav_about',
                            'front.services' => 'nav_services',
                            'front.donations' => 'nav_campaigns',
                            'front.events' => 'nav_events',
                            'front.contact' => 'nav_contact',
                        ] as $routeName => $label)
                            <a href="{{ route($routeName) }}" @if (request()->routeIs($routeName)) aria-current="page" @endif
                                class="nav-item nav-link {{ request()->routeIs($routeName) ? 'active' : '' }}">{{ __("front.$label") }}</a>
                        @endforeach
                    </div>
                    <div class="navbar-nav nav-aux">
                        @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                            @if ($localeCode !== app()->getLocale())
                                <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                                    data-turbo="false" hreflang="{{ $localeCode }}" lang="{{ $localeCode }}" class="nav-item nav-link lang-switch"
                                    title="{{ __('front.switch_language') }}"><i class="fa fa-language" aria-hidden="true"></i><span>{{ $properties['native'] }}</span></a>
                            @endif
                        @endforeach

                        @auth
                            @if (auth()->user()->type === 'admin')
                                <a href="{{ route('dashboard') }}" data-turbo="false" class="nav-item nav-link">{{ __('front.nav_dashboard') }}</a>
                            @endif
                            <a href="{{ route('front.account') }}"
                                class="nav-item nav-link {{ request()->routeIs('front.account') ? 'active' : '' }}"><i
                                    class="fa fa-circle-user me-1" aria-hidden="true"></i>{{ __('front.nav_account') }}</a>
                            <form method="POST" action="{{ route('logout') }}" class="d-flex">
                                @csrf
                                <button type="submit" class="nav-item nav-link btn btn-link border-0">{{ __('front.nav_logout') }}</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" data-turbo="false" class="nav-item nav-link"><i class="fa fa-circle-user me-1"
                                    aria-hidden="true"></i>{{ __('front.nav_login') }}</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>
