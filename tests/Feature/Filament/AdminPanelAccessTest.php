<?php

use App\Models\User;

test('admin can access the admin panel', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk();
});

test('regular user cannot access the admin panel', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $this->actingAs($user)
        ->get('/admin')
        ->assertForbidden();
});

test('guest is redirected to admin login', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});
