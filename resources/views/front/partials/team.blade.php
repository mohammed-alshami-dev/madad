@if ($teams->isNotEmpty())
    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeIn" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="section-title bg-white text-center text-primary px-3">{{ __('front.team_label') }}</p>
                <h1 class="display-6 mb-4">{{ setting('team_title') }}</h1>
            </div>
            <div class="row g-4">
                @foreach ($teams as $team)
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.{{ $loop->iteration }}s">
                        <div class="team-item d-flex h-100 p-4">
                            <div class="team-detail pe-4">
                                <img class="img-fluid mb-4" src="{{ asset($team->image) }}" alt="{{ $team->title_trans }}">
                                <h3>{{ $team->title_trans }}</h3>
                                <span>{{ $team->tr('position') }}</span>
                            </div>
                            @php
                                $socials = array_filter([
                                    'fab fa-facebook-f' => $team->facebook,
                                    'fab fa-x-twitter' => $team->x,
                                    'fab fa-instagram' => $team->instagram,
                                    'fab fa-linkedin-in' => $team->linkedIn,
                                    'fab fa-youtube' => $team->youTube,
                                ]);
                            @endphp
                            @if ($socials)
                                <div class="team-social bg-light d-flex flex-column justify-content-center flex-shrink-0 p-4">
                                    @foreach ($socials as $icon => $url)
                                        <a class="btn btn-square btn-primary my-2" href="{{ $url }}" target="_blank" rel="noopener"><i class="{{ $icon }}"></i></a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Team End -->
@endif
