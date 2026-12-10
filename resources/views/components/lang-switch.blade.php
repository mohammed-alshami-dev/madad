{{-- Language switch: a small two-segment pill. The current language is filled amber, the other one is a link. --}}
<div class="lang-switch" role="group" aria-label="{{ __('front.switch_language') }}">
    @foreach (LaravelLocalization::getSupportedLocales() as $code => $properties)
        @if ($code === app()->getLocale())
            <span class="lang-seg is-current" lang="{{ $code }}" aria-current="true">{{ __("front.lang_short_$code") }}</span>
        @else
            <a class="lang-seg" href="{{ LaravelLocalization::getLocalizedURL($code, null, [], true) }}" data-turbo="false"
                hreflang="{{ $code }}" lang="{{ $code }}" title="{{ $properties['native'] }}">{{ __("front.lang_short_$code") }}</a>
        @endif
    @endforeach
</div>
