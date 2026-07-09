<?php

/**
 * Memastikan halaman awal menggunakan shell dashboard WMS berbasis Modernize.
 */
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('mengarahkan tamu ke halaman login', function () {
    $this->get('/')
        ->assertRedirect('/login');
});

it('menampilkan dashboard WMS saat login', function () {
    $user = \App\Models\User::factory()->create();
    
    $this->actingAs($user)
        ->get('/')
        ->assertOk();
});
