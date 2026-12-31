<?php

namespace App\Policies;

use App\Models\Upload;
use App\Models\User;

class UploadPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('media.view');
    }

    public function view(User $user, Upload $upload): bool
    {
        return $user->hasPermission('media.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('media.upload');
    }

    public function update(User $user, Upload $upload): bool
    {
        return $user->hasPermission('media.edit');
    }

    public function delete(User $user, Upload $upload): bool
    {
        return $user->hasPermission('media.delete')
            || ($user->hasPermission('media.delete_own') && $upload->user_id === $user->getKey());
    }
}
