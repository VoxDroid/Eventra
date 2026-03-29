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

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

uses(RefreshDatabase::class);

test('profile page can be rendered', function () {
    $user = User::factory()->create();

    $response = actingAs($user)->get('/profile/edit');

    $response->assertStatus(200);
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = actingAs($user)->patch('/profile/update', [
        'name' => 'New Name',
        'email' => 'new@example.com',
        'username' => 'newusername',
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect('/profile/edit');

    $user->refresh();

    $this->assertSame('New Name', $user->name);
    $this->assertSame('new@example.com', $user->email);
    $this->assertSame('newusername', $user->username);
});

test('public profile page can be rendered', function () {
    $user = User::factory()->create([
        'username' => 'testuser',
    ]);

    $response = get('/users/testuser');

    $response->assertStatus(200);
});

test('profile page is not accessible for guests', function () {
    $response = get('/profile/edit');

    $response->assertRedirect('/login');
});

test('avatar can be updated', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $file = UploadedFile::fake()->image('avatar.jpg');

    $response = actingAs($user)->post('/profile/avatar', [
        'avatar' => $file,
    ]);

    $response->assertRedirect('/profile/edit');
    $response->assertSessionHas('status', 'avatar-updated');

    expect($user->fresh()->getMedia('avatars'))->not->toBeEmpty();
});
