<?php

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Image;
use App\Models\Message;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\ContentSeeder;

beforeEach(function () {
    $this->seed(ContentSeeder::class);
    $this->admin = User::factory()->admin()->create();
});

test('guests and donors cannot open the dashboard', function () {
    $this->get('/en/dashboard')->assertRedirect();
    $this->actingAs(User::factory()->create())->get('/en/dashboard')->assertRedirect(route('front.index'));
    $this->actingAs(User::factory()->create())->get('/en/dashboard/settings')->assertRedirect(route('front.index'));
});

test('every dashboard page opens for the admin', function () {
    $campaign = Campaign::first();
    Message::create(['name' => 'A', 'email' => 'a@example.com', 'subject' => 'S', 'message' => 'M']);
    Payment::create(['campaign_id' => $campaign->id, 'amount' => 5, 'payment_gateway' => 'stripe', 'status' => 'completed', 'transaction_number' => 'x']);

    foreach (['', '/campaigns', '/campaigns/create', "/campaigns/{$campaign->id}/edit", '/categories', '/categories/create',
        '/services', '/services/create', '/sliders', '/sliders/create', '/statistics', '/statistics/create', '/events',
        '/events/create', '/teams', '/teams/create', '/testimonials', '/testimonials/create', '/donations',
        '/donations?status=completed', '/donors', '/subscriptions', '/messages', '/settings'] as $path) {
        $this->actingAs($this->admin)->get("/en/dashboard{$path}")->assertOk();
    }
});

test('settings are saved per language and empty fields fall back to the default', function () {
    $this->actingAs($this->admin)->put('/en/dashboard/settings', [
        'call_us' => '+970 59 000 0000',
        'facebook' => 'https://facebook.com/madad',
        'about_title_ar' => 'عنوان جديد',
        'about_title_en' => '',
    ])->assertRedirect(route('dashboard.settings'));

    expect(Setting::where('key', 'about_title_ar')->value('value'))->toBe('عنوان جديد');
    expect(Setting::where('key', 'about_title_en')->exists())->toBeFalse();

    $this->get('/en/about')->assertSee(e(__('front.about_title', [], 'en')), false)->assertSee('+970 59 000 0000');
    app()->setLocale('ar');
    expect(setting('about_title'))->toBe('عنوان جديد');
});

test('settings reject invalid links', function () {
    $this->actingAs($this->admin)->put('/en/dashboard/settings', ['facebook' => 'javascript:alert(1)'])
        ->assertSessionHasErrors('facebook');
});

test('a category with campaigns is not deleted', function () {
    $category = Category::has('campaigns')->first();

    $this->actingAs($this->admin)->delete("/en/dashboard/categories/{$category->id}")->assertRedirect();

    expect(Category::whereKey($category->id)->exists())->toBeTrue();
});

test('a campaign with completed donations is not deleted', function () {
    $campaign = Campaign::first();
    Payment::create(['campaign_id' => $campaign->id, 'amount' => 5, 'payment_gateway' => 'stripe', 'status' => 'completed', 'transaction_number' => 'x']);

    $this->actingAs($this->admin)->delete("/en/dashboard/campaigns/{$campaign->id}")->assertRedirect();

    expect(Campaign::whereKey($campaign->id)->exists())->toBeTrue();
});

test('a gallery image can only be deleted through its own campaign', function () {
    [$first, $second] = Campaign::take(2)->get();
    $image = $first->gallery()->create(['path' => 'uploads/campaigns/test-missing.jpg', 'type' => 'gallery']);

    $this->actingAs($this->admin)->delete("/en/dashboard/campaigns/{$second->id}/images/{$image->id}")->assertNotFound();
    $this->actingAs($this->admin)->delete("/en/dashboard/campaigns/{$first->id}/images/{$image->id}")->assertOk();

    expect(Image::whereKey($image->id)->exists())->toBeFalse();
});

test('services accept a Font Awesome icon class but not arbitrary markup', function () {
    $data = ['title_en' => 'T', 'title_ar' => 'ت', 'content_en' => 'C', 'content_ar' => 'م'];

    $this->actingAs($this->admin)->post('/en/dashboard/services', $data + ['icon_class' => '"><script>'])
        ->assertSessionHasErrors('icon_class');

    $this->actingAs($this->admin)->post('/en/dashboard/services', $data + ['icon_class' => 'fa-solid fa-heart'])
        ->assertRedirect(route('dashboard.services.index'));
});

test('uploads must be images, also when editing', function () {
    $team = App\Models\Team::create(['title' => ['en' => 'A', 'ar' => 'أ'], 'position' => ['en' => 'B', 'ar' => 'ب'], 'image' => 'uploads/default/slider.png']);
    $php = Illuminate\Http\UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;');

    $this->actingAs($this->admin)->put("/en/dashboard/teams/{$team->id}", [
        'title_en' => 'A', 'title_ar' => 'أ', 'position_en' => 'B', 'position_ar' => 'ب', 'image' => $php,
    ])->assertSessionHasErrors('image');

    expect($team->fresh()->image)->toBe('uploads/default/slider.png');
});
