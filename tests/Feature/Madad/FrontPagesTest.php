<?php

use App\Models\Campaign;
use Database\Seeders\ContentSeeder;

dataset('locales', ['ar', 'en']);

test('every public page opens', function (string $locale) {
    $this->inLocale($locale)->seed(ContentSeeder::class);
    $campaign = Campaign::first();

    foreach (['', '/about', '/services', '/donations', '/events', '/features', '/teams', '/testimonials', '/contact', '/credits', '/login', '/register', '/forgot-password', "/donate/{$campaign->id}"] as $path) {
        $this->get("/{$locale}{$path}")->assertOk();
    }
})->with('locales');

test('English pages are left-to-right', function () {
    $this->seed(ContentSeeder::class);
    $this->get('/en')->assertSee('dir="ltr"', false)->assertSee(__('front.slogan', [], 'en'));
});

test('Arabic pages are right-to-left', function () {
    $this->inLocale('ar')->seed(ContentSeeder::class);
    $this->get('/ar')->assertSee('dir="rtl"', false)->assertSee(__('front.slogan', [], 'ar'));
});

test('the campaigns page lists active campaigns and filters by category', function () {
    $this->seed(ContentSeeder::class);
    $campaign = Campaign::with('category')->first();
    $other = Campaign::where('category_id', '!=', $campaign->category_id)->first();

    $this->get('/en/donations')->assertSee($campaign->title['en'])->assertSee($other->title['en']);

    $this->get('/en/donations?category=' . $campaign->category_id)
        ->assertViewHas('campaigns', fn ($list) => $list->contains('id', $campaign->id) && ! $list->contains('id', $other->id));
});

test('inactive campaigns are hidden and cannot be opened', function () {
    $this->seed(ContentSeeder::class);
    $campaign = Campaign::first();
    $campaign->update(['status' => 'inactive']);

    $this->get('/en/donations')->assertDontSee($campaign->title['en']);
    $this->get("/en/donate/{$campaign->id}")->assertNotFound();
});

test('unknown pages show the translated 404 page', function () {
    $this->inLocale('ar');
    $this->get('/ar/no-such-page')->assertNotFound()->assertSee(__('front.not_found_title', [], 'ar'));
});

test('campaign text is escaped', function () {
    $this->seed(ContentSeeder::class);
    Campaign::first()->update(['title' => ['en' => '<script>alert(1)</script>', 'ar' => 'x']]);

    $this->get('/en/donations')->assertDontSee('<script>alert(1)</script>', false);
});
