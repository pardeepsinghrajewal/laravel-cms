<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('comments.view')
            || $user->hasPermission('comments.view_own');
    }

    public function view(User $user, Comment $comment): bool
    {
        return $user->hasPermission('comments.view')
            || ($user->hasPermission('comments.view_own') && $comment->user_id === $user->getKey());
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('comments.create');
    }

    public function update(User $user, Comment $comment): bool
    {
        return $user->hasPermission('comments.edit')
            || ($user->hasPermission('comments.edit_own') && $comment->user_id === $user->getKey());
    }

    public function approve(User $user): bool
    {
        return $user->hasPermission('comments.approve');
    }

    public function unapprove(User $user): bool
    {
        return $user->hasPermission('comments.unapprove');
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $user->hasPermission('comments.delete')
            || ($user->hasPermission('comments.delete_own') && $comment->user_id === $user->getKey());
    }
}
