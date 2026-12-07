<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/en/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/en/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('front.index', absolute: false));
});

test('admins are sent to the dashboard after login', function () {
    $admin = User::factory()->admin()->create();

    $this->post('/en/login', ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/en/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/en/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
