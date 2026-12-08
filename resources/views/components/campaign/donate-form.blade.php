@props(['campaign'])
{{-- One form, one button. The button text follows the chosen amount. --}}
<form class="donate-form-panel" action="{{ route('front.donate_process') }}" method="POST" id="donate-form">
    @csrf
    <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
    <input type="hidden" name="payment_gateway" value="stripe">

    <x-amount-picker prefix="campaign-amount" />

    @auth
        <label class="donate-anon">
            <input type="checkbox" name="anonymous" value="1" @checked(old('anonymous'))>
            <span>{{ __('front.anonymous_donation') }}</span>
        </label>
    @endauth

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <button class="btn btn-primary donate-submit" type="submit" data-amount-label="{{ __('front.donate_amount', ['amount' => '{amount}']) }}"
        data-amount-empty="{{ __('front.donate_now') }}">{{ __('front.donate_now') }}</button>
    <p class="donate-secure"><i class="fa fa-lock" aria-hidden="true"></i>{{ __('front.secure_payment_note') }}</p>
</form>
