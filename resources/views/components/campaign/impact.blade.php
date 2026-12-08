{{-- What a donation covers. Prints nothing when the campaign has no unit cost. --}}
@if ($lines)
    <section class="impact" aria-labelledby="impact-title-{{ $campaign->id }}">
        <h3 class="impact-title" id="impact-title-{{ $campaign->id }}">{{ __('front.impact_title') }}</h3>
        <dl class="impact-list">
            @foreach ($lines as $line)
                <div class="impact-row">
                    <dt><bdi>${{ $line['amount'] }}</bdi></dt>
                    <dd>{{ $line['text'] }}</dd>
                </div>
            @endforeach
        </dl>
        <p class="impact-note">
            {!! __('front.impact_basis', ['unit' => e($unit), 'cost' => '<bdi>' . money($campaign->unit_cost) . '</bdi>']) !!}
        </p>
    </section>
@endif
