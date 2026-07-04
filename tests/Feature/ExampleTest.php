<?php

/**
 * Memastikan halaman awal menggunakan shell dashboard WMS berbasis Modernize.
 */
it('menampilkan dashboard WMS dengan struktur layout Modernize', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Next DBM WMS')
        ->assertSee('Dashboard')
        ->assertSee('main-wrapper', false)
        ->assertSee('left-sidebar', false)
        ->assertSee('page-wrapper', false);
});
