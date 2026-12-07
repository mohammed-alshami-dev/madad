<?php

use App\Models\Campaign;
use App\Models\Payment;
use App\Models\User;
use Database\Seeders\ContentSeeder;

test('guests are asked to log in', function () {
    $this->get('/en/account')->assertRedirect();
    expect(auth()->check())->toBeFalse();
});

test('donors see only their own donations', function () {
    $this->seed(ContentSeeder::class);
    $campaign = Campaign::first();
    [$me, $other] = User::factory()->count(2)->create();
    Payment::create(['campaign_id' => $campaign->id, 'user_id' => $me->id, 'amount' => 77, 'payment_gateway' => 'stripe', 'status' => 'completed', 'transaction_number' => 'a']);
    Payment::create(['campaign_id' => $campaign->id, 'user_id' => $other->id, 'amount' => 999, 'payment_gateway' => 'stripe', 'status' => 'completed', 'transaction_number' => 'b']);

    $this->actingAs($me)->get('/en/account')->assertOk()->assertSee('$77')->assertDontSee('$999');
});

test('donors can update their details; a new email must be verified again', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch('/en/account', ['name' => 'New Name', 'email' => 'new@example.com'])
        ->assertRedirect(route('front.account'));

    expect($user->fresh())->name->toBe('New Name')->email_verified_at->toBeNull();
});

test('the email must be unique', function () {
    $taken = User::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($user)->patch('/en/account', ['name' => 'X', 'email' => $taken->email])
        ->assertSessionHasErrorsIn('updateProfile', 'email');
});
