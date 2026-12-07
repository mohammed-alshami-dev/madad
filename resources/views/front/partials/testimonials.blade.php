@if ($testimonials->isNotEmpty())
    <!-- Testimonial Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-12 col-lg-4 col-xl-3 wow fadeIn" data-wow-delay="0.1s">
                    <div class="testimonial-title">
                        <h1 class="display-6 mb-4">{{ setting('testimonial_title') }}</h1>
                        <p class="fs-5 mb-0">{{ setting('testimonial_description') }}</p>
                    </div>
                </div>
                <div class="col-md-12 col-lg-8 col-xl-9">
                    <div class="owl-carousel testimonial-carousel wow fadeIn" data-wow-delay="0.3s">
                        @foreach ($testimonials as $testimonial)
                            <div class="testimonial-item">
                                <div class="row g-5 align-items-center">
                                    <div class="col-md-6">
                                        <div class="testimonial-img">
                                            <img class="img-fluid" src="{{ asset($testimonial->image) }}" alt="{{ $testimonial->title_trans }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="testimonial-text pb-5 pb-md-0">
                                            @if ($testimonial->rate)
                                                <div class="mb-2">
                                                    @for ($i = 0; $i < min(5, (int) $testimonial->rate); $i++)
                                                        <i class="fa fa-star text-primary"></i>
                                                    @endfor
                                                </div>
                                            @endif
                                            <p class="fs-5">{{ $testimonial->review }}</p>
                                            <div class="d-flex align-items-center">
                                                <div class="btn-lg-square bg-light text-secondary flex-shrink-0">
                                                    <i class="fa fa-quote-right fa-2x"></i>
                                                </div>
                                                <div class="ps-3">
                                                    <h5 class="mb-0">{{ $testimonial->title_trans }}</h5>
                                                    <span>{{ $testimonial->tr('position') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->
@endif
