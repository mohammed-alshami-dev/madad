{{-- Campaign card. Expects $campaign (with image, category, donations loaded). --}}
<div class="donation-item d-flex h-100 p-4">
    <div class="donation-progress d-flex flex-column flex-shrink-0 text-center me-4">
        <h6 class="mb-0">{{ __('front.raised') }}</h6>
        <span class="mb-2"><bdi>{{ money($campaign->raised) }}</bdi></span>
        <div class="progress d-flex align-items-end w-100 h-100 mb-2">
            <div class="progress-bar w-100 bg-secondary" role="progressbar" aria-valuenow="{{ $campaign->progress }}"
                aria-valuemin="0" aria-valuemax="100">
                @if ($campaign->progress > 0)
                    <span class="fs-5"><bdi>{{ $campaign->progress }}%</bdi></span>
                @endif
            </div>
        </div>
        <h6 class="mb-0">{{ __('front.goal') }}</h6>
        <span><bdi>{{ money($campaign->goal) }}</bdi></span>
    </div>
    <div class="donation-detail d-flex flex-column">
        <div class="position-relative mb-4">
            <a href="{{ route('front.donate', $campaign->id) }}">
                <img class="img-fluid w-100 campaign-img"
                    src="{{ asset($campaign->image?->path ?? 'uploads/default/slider.png') }}"
                    alt="{{ $campaign->title_trans }}" loading="lazy">
            </a>
            @if ($campaign->category->exists)
                <span class="btn btn-sm btn-secondary px-3 position-absolute top-0 end-0">
                    {{ $campaign->category->title_trans }}
                </span>
            @endif
        </div>
        <a href="{{ route('front.donate', $campaign->id) }}" class="h3 d-inline-block">{{ $campaign->title_trans }}</a>
        <p>{{ \Illuminate\Support\Str::limit($campaign->content_trans, 160, '…', preserveWords: true) }}</p>
        <a href="{{ route('front.donate', $campaign->id) }}" class="btn btn-primary w-100 py-3 mt-auto">
            <i class="fa fa-hand-holding-heart me-2"></i>{{ __('front.donate_now') }}
        </a>
    </div>
</div>
