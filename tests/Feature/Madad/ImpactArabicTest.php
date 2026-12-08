<?php

use App\Models\Campaign;
use Database\Seeders\ContentSeeder;

// Separate file: the Arabic routes need the app booted in Arabic before anything is seeded.
test('the donation page is also available in Arabic', function () {
    $this->inLocale('ar')->seed(ContentSeeder::class);
    $campaign = Campaign::first();

    $this->get("/ar/donate/{$campaign->id}")->assertOk()->assertSee('ماذا يغطي تبرعك');
});
