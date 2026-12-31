<?php

namespace App\Policies;

use App\Models\Permission;
use App\Models\User;

class PermissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage-users');
    }

    public function create(User $user): bool
    {
        return $user->can('manage-users');
    }

    public function update(User $user, Permission $permission): bool
    {
        return $user->can('manage-users');
    }

    public function delete(User $user, Permission $permission): bool
    {
        return $user->can('manage-users');
    }
}
