{{-- Campaign card. Expects $campaign (with image, category, donations loaded). --}}
@php $url = route('front.donate', $campaign->id); @endphp
<article class="campaign-card h-100">
    <a href="{{ $url }}" class="campaign-card-media" tabindex="-1" aria-hidden="true">
        <img class="campaign-img" src="{{ asset($campaign->image?->path ?? 'uploads/default/slider.webp') }}" alt=""
            loading="lazy">
        @if ($campaign->category->exists)
            <span class="campaign-card-tag">{{ $campaign->category->title_trans }}</span>
        @endif
    </a>
    <div class="campaign-card-body">
        <h3 class="campaign-card-title"><a href="{{ $url }}">{{ $campaign->title_trans }}</a></h3>
        <p class="campaign-card-text">{{ \Illuminate\Support\Str::limit($campaign->content_trans, 130, '…', preserveWords: true) }}</p>

        <div class="campaign-card-progress">
            <div class="d-flex justify-content-between align-items-baseline mb-2">
                <span><span class="campaign-card-label">{{ __('front.raised') }}</span>
                    <strong><bdi>{{ money($campaign->raised) }}</bdi></strong></span>
                <span class="campaign-card-percent"><bdi>{{ $campaign->progress }}%</bdi></span>
            </div>
            <div class="progress" role="progressbar" aria-valuenow="{{ $campaign->progress }}" aria-valuemin="0"
                aria-valuemax="100" aria-label="{{ __('front.raised') }} {{ $campaign->progress }}%">
                <div class="progress-bar" style="width: {{ $campaign->progress }}%"></div>
            </div>
            <div class="campaign-card-goal">{{ __('front.goal') }}: <bdi>{{ money($campaign->goal) }}</bdi></div>
        </div>

        <a href="{{ $url }}" class="btn btn-primary w-100 mt-auto">
            <i class="fa fa-heart me-2" aria-hidden="true"></i>{{ __('front.donate_now') }}
            <span class="visually-hidden">: {{ $campaign->title_trans }}</span>
        </a>
    </div>
</article>
