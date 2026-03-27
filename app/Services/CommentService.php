<?php

namespace App\Services;

class CommentService
{
    protected array $badWords = ['badword1', 'badword2', 'spam']; // Simple profanity list for now

    /**
     * Filter the content of a comment for inappropriate words.
     */
    public function filterContent(string $content): string
    {
        return str_ireplace($this->badWords, '****', $content);
    }
}
