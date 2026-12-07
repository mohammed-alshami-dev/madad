<div class="container-fluid py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="auth-card bg-light p-4 p-md-5 wow fadeIn" data-wow-delay="0.1s">
                    <h2 class="mb-2 text-center">{{ $title }}</h2>
                    @isset($subtitle)
                        <p class="text-center mb-4">{{ $subtitle }}</p>
                    @endisset
                    @if (session('status') && ! in_array(session('status'), ['verification-link-sent', 'password-updated']))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</div>
