<?php

use App\Models\Message;
use App\Models\Subscription;

test('the contact form validates and saves the message', function () {
    $this->inLocale('ar');

    $this->post('/ar/contact', [])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

    $this->post('/ar/contact', [
        'name' => 'سارة',
        'email' => 'sara@example.com',
        'subject' => 'تطوع',
        'message' => str_repeat('أرغب بالتطوع. ', 50),
    ])->assertRedirect(route('front.contact'));

    expect(Message::where('email', 'sara@example.com')->exists())->toBeTrue();
});

test('the contact form is rate limited', function () {
    $data = ['name' => 'A', 'email' => 'a@example.com', 'subject' => 'S', 'message' => 'M'];

    foreach (range(1, 5) as $i) {
        $this->post('/en/contact', $data)->assertRedirect();
    }

    $this->post('/en/contact', $data)->assertStatus(429);
});

test('newsletter subscription is saved once per email', function () {
    $this->post('/en/subscribe', ['email' => 'Fan@Example.com'])->assertRedirect();
    $this->post('/en/subscribe', ['email' => 'fan@example.com'])->assertRedirect();
    $this->post('/en/subscribe', ['email' => 'not-an-email'])->assertSessionHasErrors('email');

    expect(Subscription::where('email', 'fan@example.com')->count())->toBe(1);
});
