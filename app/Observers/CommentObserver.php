<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Observers;

use App\Models\Comment;
use App\Services\CommentService;

class CommentObserver
{
    public function __construct(protected CommentService $commentService) {}

    /**
     * Handle the Comment "creating" event.
     */
    public function creating(Comment $comment): void
    {
        $comment->content = $this->commentService->filterContent($comment->content);
    }
}
