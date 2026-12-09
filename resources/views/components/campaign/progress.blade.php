@props(['campaign'])
{{-- Raised so far, goal, progress bar and the three live numbers. --}}
@php
    $remaining = max(0, $campaign->goal - $campaign->raised);
    $donationCount = $campaign->donations->where('status', 'completed')->count();
@endphp
<section class="funding" aria-labelledby="funding-title">
    <h2 class="visually-hidden" id="funding-title">{{ __('front.campaign_progress') }}</h2>
    <p class="funding-raised"><bdi>{{ money($campaign->raised) }}</bdi></p>
    <p class="funding-goal">{!! __('front.raised_of_goal', ['goal' => '<bdi>' . money($campaign->goal) . '</bdi>']) !!}</p>

    <div class="progress funding-bar" role="progressbar" aria-label="{{ __('front.campaign_progress') }}"
        aria-valuenow="{{ $campaign->progress }}" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar" style="width: {{ max($campaign->progress, 1) }}%"></div>
    </div>

    <dl class="funding-stats">
        <div><dt>{{ __('front.campaign_progress') }}</dt><dd><bdi>{{ $campaign->progress }}%</bdi></dd></div>
        <div><dt>{{ __('front.campaign_donations_count') }}</dt><dd>{{ number_format($donationCount) }}</dd></div>
        <div><dt>{{ __('front.campaign_remaining') }}</dt><dd><bdi>{{ money($remaining) }}</bdi></dd></div>
    </dl>

    @if ($remaining <= 0)
        <p class="funding-reached">{{ __('front.campaign_reached') }}</p>
    @endif
</section>
