<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Comment $comment): bool
    {
        return false;
    }

    public function delete(User $user, Comment $comment): bool
    {
        $isCommentOwner = $comment->user_id !== null && $user->id === $comment->user_id;
        $isPostOwner    = $user->id === $comment->post->user_id;

        return $isCommentOwner || $isPostOwner;
    }
}
