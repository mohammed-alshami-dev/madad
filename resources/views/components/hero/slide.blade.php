@props(['slider' => null, 'index' => 1, 'count' => 1])
{{-- One hero photo. The words stay still (see front/partials/hero.blade.php); only the photo changes. --}}
<div class="hero-slide" role="group" aria-roledescription="slide" aria-label="{{ $index }} / {{ $count }}">
    <div class="hero-photo" aria-hidden="true">
        <img src="{{ asset($slider?->image?->path ?? 'uploads/default/slider.webp') }}" alt=""
            @if ($index === 1) fetchpriority="high" @else loading="lazy" @endif>
    </div>
</div>
