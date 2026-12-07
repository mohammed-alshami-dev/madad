@if ($allCampaigns->isNotEmpty())
    <!-- Donate Start -->
    <div class="container-fluid donate py-5" id="quick-donate">
        <div class="container">
            <div class="row g-0">
                <div class="col-lg-7 donate-text bg-light py-5 wow fadeIn" data-wow-delay="0.1s">
                    <div class="d-flex flex-column justify-content-center h-100 p-5 wow fadeIn" data-wow-delay="0.3s">
                        <h1 class="display-6 mb-4">{{ setting('donate_title') }}</h1>
                        <p class="fs-5 mb-0">{{ setting('donate_description') }}</p>
                    </div>
                </div>
                <div class="col-lg-5 donate-form bg-primary py-5 text-center wow fadeIn" data-wow-delay="0.5s">
                    <div class="h-100 p-5">
                        <form action="{{ route('front.donate_process') }}" method="POST">
                            @csrf
                            <input type="hidden" name="payment_gateway" value="stripe">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <select class="form-select" id="quick_campaign" name="campaign_id" required>
                                            @foreach ($allCampaigns as $item)
                                                <option value="{{ $item->id }}">{{ $item->title_trans }}</option>
                                            @endforeach
                                        </select>
                                        <label for="quick_campaign">{{ __('front.choose_campaign') }}</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="amount-options" dir="ltr">
                                        @foreach ([10, 25, 50, 100, 250] as $amount)
                                            <input type="radio" class="btn-check" name="fixed_amount" id="quick_amount{{ $amount }}"
                                                value="{{ $amount }}" autocomplete="off" @checked($loop->iteration === 2)>
                                            <label class="btn btn-light" for="quick_amount{{ $amount }}">${{ $amount }}</label>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="number" min="1" step="1" name="custom_amount" class="form-control"
                                            id="quick_custom_amount" placeholder="{{ __('front.custom_amount') }}">
                                        <label for="quick_custom_amount">{{ __('front.custom_amount') }}</label>
                                    </div>
                                </div>
                                @auth
                                    <div class="col-12 text-start">
                                        <label><input type="checkbox" name="anonymous" value="1" class="me-2">{{ __('front.anonymous_donation') }}</label>
                                    </div>
                                @endauth
                                <div class="col-12">
                                    <button class="btn btn-secondary py-3 w-100" type="submit">{{ __('front.donate_now') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Donate End -->
@endif
