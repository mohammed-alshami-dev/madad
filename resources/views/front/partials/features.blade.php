<!-- Features Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="rounded overflow-hidden">
                    <div class="row g-0">
                        @php
                            $statItems = [
                                ['icon' => 'fa-hand-holding-heart', 'value' => $stats['campaigns'], 'label' => __('front.stat_campaigns')],
                                ['icon' => 'fa-dollar-sign', 'value' => $stats['raised'], 'label' => __('front.stat_raised')],
                                ['icon' => 'fa-circle-check', 'value' => $stats['donations'], 'label' => __('front.stat_donations')],
                                ['icon' => 'fa-users', 'value' => $stats['donors'], 'label' => __('front.stat_donors')],
                            ];
                        @endphp
                        @foreach ($statItems as $item)
                            @php $dark = in_array($loop->iteration, [2, 3]); @endphp
                            <div class="col-sm-6">
                                <div class="text-center py-5 px-4 h-100 {{ $dark ? 'bg-secondary' : 'bg-mint' }}">
                                    <span class="stat-badge mb-3"><i class="fa {{ $item['icon'] }} fa-2x" aria-hidden="true"></i></span>
                                    <h1 class="display-5 mb-0 {{ $dark ? 'text-white' : '' }}" data-toggle="counter-up">
                                        {{ number_format($item['value']) }}</h1>
                                    <span class="{{ $dark ? 'text-white' : 'text-dark' }}">{{ $item['label'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h1 class="display-6 mb-4">{{ setting('feature_title') }}</h1>
                <p class="mb-4">{{ setting('feature_description') }}</p>
                @foreach ([1, 2, 3] as $i)
                    <p class="text-dark"><i
                            class="fa fa-check text-primary me-2"></i>{{ __("front.feature_point_$i") }}</p>
                @endforeach
                <div class="d-flex mt-4">
                    <a class="btn btn-primary py-3 px-4 me-3" href="{{ route('front.donations') }}">{{ __('front.donate_now') }}</a>
                    @guest
                        <a class="btn btn-secondary py-3 px-4" href="{{ route('register') }}" data-turbo="false">{{ __('front.join_us') }}</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Features End -->
