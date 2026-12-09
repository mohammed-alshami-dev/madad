@props(['prefix' => 'method', 'default' => 'stripe'])
{{-- Choose how to pay. The chosen value is posted as payment_gateway. --}}
<fieldset class="pay-methods">
    <legend class="pay-methods-title">{{ __('front.payment_method') }}</legend>
    @foreach (['stripe' => ['fa-regular fa-credit-card', 'method_card'], 'paypal' => ['fa-brands fa-paypal', 'method_paypal']] as $value => [$icon, $label])
        <input type="radio" class="btn-check" name="payment_gateway" id="{{ $prefix }}-{{ $value }}" value="{{ $value }}"
            autocomplete="off" @checked(old('payment_gateway', $default) === $value)>
        <label class="pay-method" for="{{ $prefix }}-{{ $value }}">
            <i class="{{ $icon }}" aria-hidden="true"></i>{{ __("front.$label") }}
        </label>
    @endforeach
</fieldset>
