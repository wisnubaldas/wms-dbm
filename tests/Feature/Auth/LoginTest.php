<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the login page', function () {
    $response = $this->get('/login');
    $response->assertStatus(200);
});

it('authenticates a user with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'test@wms.com',
        'password' => bcrypt('password123'),
        'is_active' => true,
    ]);

    $response = $this->post('/login', [
        'email' => 'test@wms.com',
        'password' => 'password123',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard'));
});

it('does not authenticate a user with invalid credentials', function () {
    $user = User::factory()->create([
        'email' => 'test@wms.com',
        'password' => bcrypt('password123'),
        'is_active' => true,
    ]);

    $response = $this->post('/login', [
        'email' => 'test@wms.com',
        'password' => 'wrongpassword',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors('email');
});

it('logs the user out', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/login');
});
