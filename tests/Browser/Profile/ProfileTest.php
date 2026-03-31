<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Browser\Profile;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ProfileTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_public_profile_shows_avatar_name_bio_and_events(): void
    {
        $user = User::factory()->create([
            'name' => 'Alice Example',
            'username' => 'alice-example',
            'bio' => 'Hello from Alice',
        ]);

        $event = Event::factory()->create([
            'title' => 'Alice Event',
            'user_id' => $user->id,
            'status' => 'approved',
        ]);

        $this->browse(function (Browser $browser) use ($user, $event) {
            $browser->visit(route('profile.show', $user->username))
                ->assertSee($user->name)
                ->assertSee($user->username)
                ->assertSee($user->bio)
                ->assertSee($event->title);
        });
    }

    public function test_edit_profile_updates_profile_and_uploads_avatar(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'bio' => 'Old bio',
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            // Prepare fixture image on filesystem for upload
            $fixture = __DIR__.'/../fixtures/avatar_base64.txt';
            $tmp = sys_get_temp_dir().'/dusk-avatar.png';
            file_put_contents($tmp, base64_decode(file_get_contents($fixture)));

            $browser->loginAs($user)
                ->visit(route('profile.edit'))
                ->assertSee('Profile Information')
                ->type('name', 'New Name')
                ->type('bio', 'New bio from Dusk')
                ->press('Save Profile')
                ->visit(route('profile.show', $user->username))
                ->assertSee('New Name')
                ->assertSee('New bio from Dusk');

            // Avatar upload
            $browser->visit(route('profile.edit'))
                ->attach('avatar', $tmp)
                ->press('Upload New Picture')
                ->pause(800)
                ->visit(route('profile.show', $user->username))
                ->assertPresent('img');
        });
    }
}
