<?php

namespace App\View\Components\Campaign;

use App\Models\Campaign;
use App\Support\Impact as ImpactCalculator;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Impact extends Component
{
    public array $lines;

    public string $unit;

    public function __construct(public Campaign $campaign, array $amounts = [10, 25, 50, 100])
    {
        $this->lines = ImpactCalculator::lines($campaign, $amounts);
        $this->unit = $campaign->tr('unit_label');
    }

    public function render(): View
    {
        return view('components.campaign.impact');
    }
}
