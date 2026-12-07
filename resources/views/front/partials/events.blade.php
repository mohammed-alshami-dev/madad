@if ($events->isNotEmpty())
    <!-- Event Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeIn" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="section-title bg-white text-center text-primary px-3">{{ __('front.event_label') }}</p>
                <h1 class="display-6 mb-4">{{ setting('event_title') }}</h1>
            </div>
            <div class="row g-4">
                @foreach ($events as $event)
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.{{ $loop->iteration }}s">
                        <div class="event-item h-100 p-4">
                            <img class="img-fluid w-100 mb-4" src="{{ asset($event->image) }}" alt="{{ $event->title_trans }}">
                            <span class="h3 d-inline-block">{{ $event->title_trans }}</span>
                            <p>{{ $event->content_trans }}</p>
                            <div class="bg-light p-4">
                                @if ($event->hour)
                                    <p class="mb-1"><i class="fa fa-clock text-primary me-2"></i><bdi>{{ \Illuminate\Support\Str::substr($event->hour, 0, 5) }}</bdi></p>
                                @endif
                                @if ($event->date)
                                    <p class="mb-1"><i class="fa fa-calendar-alt text-primary me-2"></i><bdi>{{ \Illuminate\Support\Carbon::parse($event->date)->format('Y-m-d') }}</bdi></p>
                                @endif
                                @if ($event->location)
                                    <p class="mb-0"><i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $event->location }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Event End -->
@endif
