<?php

use App\Models\Campaign;
use App\Models\User;
use App\Support\Impact;
use Database\Seeders\ContentSeeder;

beforeEach(fn () => $this->seed(ContentSeeder::class));

test('a gift that buys whole units is shown as a count', function () {
    expect(Impact::describe(25, 2, 'hot meal'))->toBe('12 × hot meal');
    expect(Impact::describe(100, 2, 'hot meal'))->toBe('50 × hot meal');
});

test('a gift smaller than one unit is shown as its share of the unit', function () {
    expect(Impact::describe(25, 716, 'winter kit for a family'))->toBe('3% of a winter kit for a family');
    expect(Impact::describe(10, 716, 'winter kit for a family'))->toBe('1% of a winter kit for a family');
});

test('every seeded campaign has a unit cost and both names', function () {
    foreach (Campaign::all() as $campaign) {
        expect($campaign->unit_cost)->toBeGreaterThan(0);
        expect($campaign->unit_label)->toHaveKeys(['ar', 'en']);
    }
});

test('the donation page shows what a gift covers and has one donate button', function () {
    $campaign = Campaign::where('title->en', 'Hot Meals from Community Kitchens')->firstOrFail();

    $html = $this->get("/en/donate/{$campaign->id}")->assertOk()
        ->assertSee('What your gift covers')
        ->assertSee('12 × hot meal')
        ->assertSee('Estimated cost of one hot meal', false)
        ->getContent();

    expect(substr_count($html, 'donate-submit'))->toBe(1);
});

test('a campaign without a unit cost simply hides the section', function () {
    $campaign = Campaign::first();
    $campaign->update(['unit_cost' => null, 'unit_label' => null]);

    $this->get("/en/donate/{$campaign->id}")->assertOk()->assertDontSee('What your gift covers');
});

test('the admin can save a unit cost, and must give both names with it', function () {
    $admin = User::factory()->admin()->create();
    $campaign = Campaign::first();
    $fields = [
        'title_en' => 'T', 'title_ar' => 'ع', 'content_en' => 'C', 'content_ar' => 'م',
        'goal' => 1000, 'status' => 'active', 'category_id' => $campaign->category_id,
    ];

    $this->actingAs($admin)->put("/en/dashboard/campaigns/{$campaign->id}", $fields + [
        'unit_cost' => 5, 'unit_label_en' => 'blanket', 'unit_label_ar' => 'بطانية',
    ])->assertSessionHasNoErrors();
    expect($campaign->fresh()->unit_cost)->toBe(5.0);
    expect($campaign->fresh()->unit_label)->toBe(['en' => 'blanket', 'ar' => 'بطانية']);

    $this->actingAs($admin)->put("/en/dashboard/campaigns/{$campaign->id}", $fields + ['unit_cost' => 5])
        ->assertSessionHasErrors(['unit_label_en', 'unit_label_ar']);
});
