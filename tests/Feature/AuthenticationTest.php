<?php

use App\Models\User;

it('allows a visitor to register', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/ideas');

    $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
});

it('allows a user to log in and log out', function () {
    $user = User::factory()->create(['password' => bcrypt('password123')]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ])->assertRedirect('/ideas');

    $this->assertAuthenticatedAs($user);

    $this->post('/logout')->assertRedirect('/login');
    $this->assertGuest();
});
