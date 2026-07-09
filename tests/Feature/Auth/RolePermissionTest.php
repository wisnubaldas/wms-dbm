<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    $this->artisan('db:seed');
});

it('seeds the correct roles and permissions', function () {
    expect(Role::where('name', 'Super Admin')->exists())->toBeTrue();
    expect(Role::where('name', 'Admin Gudang')->exists())->toBeTrue();
    expect(Role::where('name', 'Operator')->exists())->toBeTrue();
    expect(Permission::where('name', 'view dashboard')->exists())->toBeTrue();
});

it('seeds the sample users with correct roles', function () {
    $superAdmin = User::where('email', 'superadmin@wms.com')->first();
    expect($superAdmin)->not->toBeNull();
    expect($superAdmin->hasRole('Super Admin'))->toBeTrue();

    $adminGudang = User::where('email', 'admin@wms.com')->first();
    expect($adminGudang)->not->toBeNull();
    expect($adminGudang->hasRole('Admin Gudang'))->toBeTrue();

    $operator = User::where('email', 'operator@wms.com')->first();
    expect($operator)->not->toBeNull();
    expect($operator->hasRole('Operator'))->toBeTrue();
});

it('gives super admin all permissions via gate before', function () {
    $superAdmin = User::where('email', 'superadmin@wms.com')->first();
    expect($superAdmin->can('do anything random'))->toBeTrue();
});
