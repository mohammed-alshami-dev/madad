@php
    $classes = [
        'completed' => 'bg-emerald-100 text-emerald-700',
        'processing' => 'bg-amber-100 text-amber-700',
        'canceled' => 'bg-red-100 text-red-700',
    ][$status] ?? 'bg-gray-100 text-gray-700';
@endphp
<span class="inline-block px-2 py-0.5 rounded text-xs font-medium {{ $classes }}">{{ __('front.status_' . $status) }}</span>
