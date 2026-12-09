@props(['campaign'])
{{-- Main photo, category tag and thumbnails. Thumbnail clicks: public/js/campaign-gallery.js --}}
@php $photos = collect([$campaign->image])->filter()->merge($campaign->gallery); @endphp
<figure class="campaign-photo">
    <img class="campaign-img" id="campaign-main-img" src="{{ asset($campaign->image?->path ?? 'uploads/default/slider.webp') }}"
        alt="{{ $campaign->title_trans }}" fetchpriority="high">
    @if ($campaign->category->exists)
        <figcaption class="campaign-card-tag">{{ $campaign->category->title_trans }}</figcaption>
    @endif
</figure>

@if ($photos->count() > 1)
    <div class="campaign-thumbs">
        @foreach ($photos as $photo)
            <button type="button" data-src="{{ asset($photo->path) }}" aria-label="{{ __('front.campaign_gallery') }} {{ $loop->iteration }}">
                <img class="campaign-img {{ $loop->first ? 'active' : '' }}" src="{{ asset($photo->path) }}" alt="" loading="lazy">
            </button>
        @endforeach
    </div>
@endif
