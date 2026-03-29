<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('edit profile page requires authentication', function () {
    $response = $this->get('/profile/edit');

    $response->assertRedirect('/login');
});

test('authenticated user can view edit profile page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/profile/edit');

    $response->assertStatus(200);
});

test('user can update profile information', function () {
    $user = User::factory()->create([
        'name' => 'Old Name',
        'username' => 'oldusername',
        'email' => 'old@example.com',
        'bio' => 'Old bio.',
    ]);

    $response = $this->actingAs($user)->patch('/profile/update', [
        'name' => 'New Name',
        'username' => 'newusername',
        'email' => 'new@example.com',
        'bio' => 'New bio.',
    ]);

    $response->assertSessionHas('status', 'profile-updated');
    $response->assertRedirect('/profile/edit');

    $user->refresh();
    expect($user->name)->toBe('New Name')
        ->and($user->username)->toBe('newusername')
        ->and($user->email)->toBe('new@example.com')
        ->and($user->bio)->toBe('New bio.');
});

test('username must be unique except for the current user', function () {
    $otherUser = User::factory()->create(['username' => 'taken']);
    $user = User::factory()->create(['username' => 'myusername']);

    $response = $this->actingAs($user)->patch('/profile/update', [
        'name' => 'Some Name',
        'username' => 'taken',
        'email' => $user->email,
    ]);

    $response->assertSessionHasErrors('username');

    // Test own username succeeds
    $response = $this->actingAs($user)->patch('/profile/update', [
        'name' => 'Some Name',
        'username' => 'myusername',
        'email' => $user->email,
    ]);

    $response->assertSessionHasNoErrors();
});

test('user can update avatar', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $file = UploadedFile::fake()->image('avatar.jpg');

    $response = $this->actingAs($user)->post('/profile/avatar', [
        'avatar' => $file,
    ]);

    $response->assertSessionHas('status', 'avatar-updated');
    $response->assertRedirect('/profile/edit');

    $user->refresh();
    expect($user->getMedia('avatars'))->not->toBeEmpty();
});

test('avatar update requires an image', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $file = UploadedFile::fake()->create('not-an-image.pdf', 100);

    $response = $this->actingAs($user)->post('/profile/avatar', [
        'avatar' => $file,
    ]);

    $response->assertSessionHasErrors('avatar');
});

test('avatar size is limited', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $file = UploadedFile::fake()->image('large.jpg')->size(3000); // 3MB

    $response = $this->actingAs($user)->post('/profile/avatar', [
        'avatar' => $file,
    ]);

    $response->assertSessionHasErrors('avatar');
});
