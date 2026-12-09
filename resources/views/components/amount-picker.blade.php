@props(['prefix' => 'amount', 'amounts' => [10, 25, 50, 100], 'default' => 25])
{{-- Preset amounts + custom amount. Behaviour lives in public/js/amount-picker.js. --}}
<div class="amount-picker">
    <div class="amount-options" dir="ltr" role="radiogroup" aria-label="{{ __('front.choose_amount') }}">
        @foreach ($amounts as $amount)
            <input type="radio" class="btn-check" name="fixed_amount" id="{{ $prefix }}-{{ $amount }}" value="{{ $amount }}"
                autocomplete="off" @checked(old('fixed_amount', old('custom_amount') ? null : $default) == $amount)>
            <label class="amount-chip" for="{{ $prefix }}-{{ $amount }}">${{ $amount }}</label>
        @endforeach
    </div>
    <label class="amount-custom" for="{{ $prefix }}-custom">
        <span>{{ __('front.custom_amount') }}</span>
        <span class="amount-custom-field" dir="ltr">
            <span aria-hidden="true">$</span>
            <input type="number" min="1" max="100000" step="1" name="custom_amount" id="{{ $prefix }}-custom"
                inputmode="numeric" value="{{ old('custom_amount') }}">
        </span>
    </label>
</div>
