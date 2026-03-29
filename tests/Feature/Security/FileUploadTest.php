<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

use App\Livewire\EventSubmissionWizard;
use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::create(['name' => 'admin']);
    $this->user = User::factory()->create();
    $this->category = Category::factory()->create();
    $this->venue = Venue::factory()->create();
});

test('submitting a non-image file as event banner returns validation error', function () {
    Storage::fake('public');
    $file = UploadedFile::fake()->create('malicious.php', 100);

    Livewire::actingAs($this->user)
        ->test(EventSubmissionWizard::class)
        ->set('title', 'Test Event')
        ->set('category_id', $this->category->id)
        ->set('description', 'This is a long enough description.')
        ->call('nextStep')
        ->set('venue_id', $this->venue->id)
        ->set('start_date', now()->addDays(1)->format('Y-m-d H:i:s'))
        ->set('end_date', now()->addDays(1)->addHours(2)->format('Y-m-d H:i:s'))
        ->call('nextStep')
        ->set('banner', $file)
        ->assertHasErrors(['banner' => 'image']);
});

test('submitting an oversized image as event banner returns validation error', function () {
    Storage::fake('public');
    $file = UploadedFile::fake()->image('huge.jpg')->size(11000); // 11MB, limit 10MB

    Livewire::actingAs($this->user)
        ->test(EventSubmissionWizard::class)
        ->set('title', 'Test Event')
        ->set('category_id', $this->category->id)
        ->set('description', 'This is a long enough description.')
        ->call('nextStep')
        ->set('venue_id', $this->venue->id)
        ->set('start_date', now()->addDays(1)->format('Y-m-d H:i:s'))
        ->set('end_date', now()->addDays(1)->addHours(2)->format('Y-m-d H:i:s'))
        ->call('nextStep')
        ->set('banner', $file)
        ->assertHasErrors(['banner' => 'max']);
});

test('uploading a non-image file as user avatar returns validation error', function () {
    Storage::fake('public');
    $file = UploadedFile::fake()->create('malicious.exe', 100);

    actingAs($this->user)->post(route('profile.avatar'), [
        'avatar' => $file,
    ])->assertSessionHasErrors('avatar');
});

test('uploading a valid image as user avatar succeeds', function () {
    Storage::fake('public');
    $file = UploadedFile::fake()->image('avatar.png');

    actingAs($this->user)->post(route('profile.avatar'), [
        'avatar' => $file,
    ])->assertRedirect();
});
test('uploading event banner stores it in the media collection', function () {
    Storage::fake('public');
    $file = UploadedFile::fake()->image('banner.jpg');

    Livewire::actingAs($this->user)
        ->test(EventSubmissionWizard::class)
        ->set('title', 'Event with Image')
        ->set('slug', 'event-with-image')
        ->set('category_id', $this->category->id)
        ->set('description', 'This is a very long description that should easily exceed the fifty characters requirement for the event submission wizard validation rules.')
        ->call('nextStep')
        ->set('venue_id', $this->venue->id)
        ->set('start_date', now()->addDays(1)->format('Y-m-d\TH:i'))
        ->set('end_date', now()->addDays(1)->addHours(2)->format('Y-m-d\TH:i'))
        ->call('nextStep')
        ->set('banner', $file)
        ->call('nextStep')
        ->call('submit')
        ->assertHasNoErrors();

    $event = Event::where('title', 'Event with Image')->first();
    $this->assertNotNull($event, 'Event was not created - likely validation failed');
    $this->assertCount(1, $event->getMedia('banner'));
    $this->assertDatabaseHas('media', [
        'model_type' => Event::class,
        'model_id' => $event->id,
        'collection_name' => 'banner',
    ]);
});
