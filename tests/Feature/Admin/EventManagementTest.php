<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Feature\Admin;

use App\Filament\Resources\Events\Pages\ListEvents;
use App\Models\Event;
use App\Models\User;
use App\Notifications\EventStatusChangedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class EventManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        // Ensure roles exist
        if (!Role::where('name', 'super_admin')->exists()) {
            Role::create(['name' => 'super_admin']);
        }

        $this->admin = User::factory()->create();
        $this->admin->assignRole('super_admin');
    }

    public function test_admin_can_approve_event(): void
    {
        Notification::fake();
        $event = Event::factory()->create(['status' => 'pending']);

        Livewire::actingAs($this->admin)
            ->test(ListEvents::class)
            ->callTableAction('approve', $event)
            ->assertHasNoTableActionErrors();

        $this->assertEquals('approved', $event->refresh()->status);
        Notification::assertSentTo($event->organizer, function (EventStatusChangedNotification $notification) {
            return $notification->status === 'approved';
        });
    }

    public function test_admin_can_deny_event_with_reason(): void
    {
        Notification::fake();
        $event = Event::factory()->create(['status' => 'pending']);

        Livewire::actingAs($this->admin)
            ->test(ListEvents::class)
            ->callTableAction('deny', $event, [
                'reason' => 'Duplicate submission',
            ])
            ->assertHasNoTableActionErrors();

        $this->assertEquals('denied', $event->refresh()->status);
        Notification::assertSentTo($event->organizer, function (EventStatusChangedNotification $notification) {
            return $notification->status === 'denied' && $notification->reason === 'Duplicate submission';
        });
    }

    public function test_admin_can_feature_event(): void
    {
        $event = Event::factory()->create(['status' => 'approved', 'is_featured' => false]);

        Livewire::actingAs($this->admin)
            ->test(ListEvents::class)
            ->callTableAction('feature', $event)
            ->assertHasNoTableActionErrors();

        $this->assertTrue($event->refresh()->is_featured);
    }

    public function test_admin_can_cancel_event(): void
    {
        Notification::fake();
        $event = Event::factory()->create(['status' => 'approved']);

        Livewire::actingAs($this->admin)
            ->test(ListEvents::class)
            ->callTableAction('cancel', $event)
            ->assertHasNoTableActionErrors();

        $this->assertEquals('cancelled', $event->refresh()->status);
        Notification::assertSentTo($event->organizer, function (EventStatusChangedNotification $notification) {
            return $notification->status === 'cancelled';
        });
    }
}
