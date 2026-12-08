<?php

namespace App\Support;

use App\Models\Campaign;

/**
 * What a donation covers, from the campaign's published unit cost.
 * Pure logic, no markup: the Blade component only prints the lines.
 */
final class Impact
{
    /** @return array<int, array{amount: int, text: string}> */
    public static function lines(Campaign $campaign, array $amounts): array
    {
        if (! $campaign->unit_cost || $campaign->unit_cost <= 0) {
            return [];
        }

        $unit = $campaign->tr('unit_label');

        return array_map(fn (int $amount) => [
            'amount' => $amount,
            'text' => self::describe($amount, (float) $campaign->unit_cost, $unit),
        ], $amounts);
    }

    /** "12 x hot meal" when the gift buys whole units, otherwise its share of one unit. */
    public static function describe(float $amount, float $unitCost, string $unit): string
    {
        $units = $amount / $unitCost;

        if ($units >= 1) {
            return __('front.impact_units', ['count' => number_format((int) floor($units)), 'unit' => $unit]);
        }

        return __('front.impact_share', ['percent' => max(1, (int) round($units * 100)), 'unit' => $unit]);
    }
}
