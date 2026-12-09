@props(['campaign'])
@php
    $url = urlencode(url()->current());
    $text = urlencode($campaign->title_trans);
    $links = [
        'WhatsApp' => ['fab fa-whatsapp', "https://wa.me/?text={$text}%20{$url}"],
        'Facebook' => ['fab fa-facebook-f', "https://www.facebook.com/sharer/sharer.php?u={$url}"],
        'X' => ['fab fa-x-twitter', "https://twitter.com/intent/tweet?url={$url}&text={$text}"],
        'Telegram' => ['fab fa-telegram-plane', "https://t.me/share/url?url={$url}&text={$text}"],
    ];
@endphp
<div class="campaign-share">
    <span>{{ __('front.share_campaign') }}</span>
    @foreach ($links as $name => [$icon, $href])
        <a href="{{ $href }}" target="_blank" rel="noopener" aria-label="{{ $name }}"><i class="{{ $icon }}" aria-hidden="true"></i></a>
    @endforeach
</div>
