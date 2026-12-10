{{-- Sign-in style pages: a human photo with a line of welcome on one side, the form on the other. --}}
<div class="auth-page container-fluid">
    <div class="auth-split">
        <aside class="auth-aside" aria-hidden="true">
            <img src="{{ asset('uploads/campaigns/madad-education-2.webp') }}" alt="">
            <p>{{ __('front.auth_welcome') }}</p>
        </aside>
        <div class="auth-card">
            <h1 class="h2 mb-2">{{ $title }}</h1>
            @isset($subtitle)
                <p class="auth-subtitle">{{ $subtitle }}</p>
            @endisset
            @if (session('status') && ! in_array(session('status'), ['verification-link-sent', 'password-updated']))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            {{ $slot }}
        </div>
    </div>
</div>
