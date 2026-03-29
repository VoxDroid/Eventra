<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests\Feature\Admin;

use App\Filament\Resources\Comments\Pages\ManageComments;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CommentModerationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        if (!Role::where('name', 'super_admin')->exists()) {
            Role::create(['name' => 'super_admin']);
        }

        $this->admin = User::factory()->create();
        $this->admin->assignRole('super_admin');
    }

    public function test_admin_can_delete_comment(): void
    {
        $comment = Comment::factory()->create();

        Livewire::actingAs($this->admin)
            ->test(ManageComments::class)
            ->callTableAction('delete', $comment)
            ->assertHasNoTableActionErrors();

        $this->assertSoftDeleted($comment);
    }

    public function test_admin_can_filter_comments_by_event(): void
    {
        $comment = Comment::factory()->create();

        Livewire::actingAs($this->admin)
            ->test(ManageComments::class)
            ->filterTable('event', $comment->event_id)
            ->assertCanSeeTableRecords([$comment]);
    }

    public function test_admin_can_search_comments_by_content(): void
    {
        $comment = Comment::factory()->create(['content' => 'Findable content']);
        $otherComment = Comment::factory()->create(['content' => 'Hidden text']);

        Livewire::actingAs($this->admin)
            ->test(ManageComments::class)
            ->searchTable('Findable content')
            ->assertCanSeeTableRecords([$comment])
            ->assertCanNotSeeTableRecords([$otherComment]);
    }
}
