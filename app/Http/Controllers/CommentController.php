<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Event;
use App\Services\CommentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function __construct(protected CommentService $commentService) {}

    /**
     * Store a newly created comment in storage.
     */
    public function store(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'min:3', 'max:1000'],
            'parent_id' => [
                'nullable',
                Rule::exists('comments', 'id')->where(fn ($query) => $query->where('event_id', $event->id)),
            ],
        ]);

        if (isset($validated['parent_id'])) {
            $parent = Comment::where('event_id', $event->id)->findOrFail($validated['parent_id']);
            $this->commentService->reply($parent, Auth::user(), $validated['content']);
        } else {
            $this->commentService->post($event, Auth::user(), $validated['content']);
        }

        return back()->with('status', 'comment-posted');
    }

    /**
     * Remove the specified comment from storage.
     */
    public function destroy(Comment $comment): RedirectResponse
    {
        // Check if user is owner of the comment
        if (Auth::id() !== $comment->user_id && !Auth::user()->hasRole('super_admin')) {
            abort(403);
        }

        $this->commentService->delete($comment);

        return back()->with('status', 'comment-deleted');
    }

    /**
     * Hide the specified comment from view (moderation).
     */
    public function hide(Comment $comment): RedirectResponse
    {
        // Check if user is moderator/admin
        if (!Auth::user()->hasAnyRole(['super_admin', 'moderator'])) {
            abort(403);
        }

        $this->commentService->hide($comment, Auth::user());

        return back()->with('status', 'comment-hidden');
    }
}
