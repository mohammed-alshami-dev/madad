{{-- Sticky header: brand, navigation, language, donate button. Needs $siteName. --}}
    <a class="skip-link" href="#main">{{ __('front.skip_to_content') }}</a>
    <header class="site-header sticky-top">
        <nav class="navbar navbar-expand-xl main-nav" aria-label="{{ __('front.nav_menu') }}">
            <div class="container-fluid header-inner">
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
                        <x-lang-switch />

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
