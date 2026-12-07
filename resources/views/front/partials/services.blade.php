@if ($services->isNotEmpty())
    <!-- Service Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-12 col-lg-4 col-xl-3 wow fadeIn" data-wow-delay="0.1s">
                    <div class="service-title">
                        <h1 class="display-6 mb-4">{{ setting('service_title') }}</h1>
                        <p class="fs-5 mb-0">{{ setting('service_description') }}</p>
                    </div>
                </div>
                <div class="col-md-12 col-lg-8 col-xl-9">
                    <div class="row g-5">
                        @foreach ($services as $service)
                            <div class="col-sm-6 col-md-4 wow fadeIn" data-wow-delay="0.{{ $loop->iteration }}s">
                                <div class="service-item h-100">
                                    <div class="btn-square bg-light mb-4">
                                        @if (\Illuminate\Support\Str::startsWith($service->icon, 'fa'))
                                            <i class="{{ $service->icon }} fa-2x text-secondary"></i>
                                        @else
                                            <img width="40" src="{{ asset($service->icon) }}" alt="">
                                        @endif
                                    </div>
                                    <h3>{{ $service->title_trans }}</h3>
                                    <p class="mb-2">{{ $service->content_trans }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->
@endif
