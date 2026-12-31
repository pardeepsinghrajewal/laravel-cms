<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('posts.view')
            || $user->hasPermission('posts.view_own');
    }

    public function view(User $user, Post $post): bool
    {
        return $user->hasPermission('posts.view')
            || ($user->hasPermission('posts.view_own') && $post->user_id === $user->getKey());
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('posts.create');
    }

    public function update(User $user, Post $post): bool
    {
        return $user->hasPermission('posts.edit')
            || ($user->hasPermission('posts.edit_own') && $post->user_id === $user->getKey());
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->hasPermission('posts.delete')
            || ($user->hasPermission('posts.delete_own') && $post->user_id === $user->getKey());
    }
}
