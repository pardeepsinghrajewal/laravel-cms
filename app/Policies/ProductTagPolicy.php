<?php

namespace App\Policies;

use App\Models\ProductTag;
use App\Models\User;

class ProductTagPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('product_tags.view');
    }

    public function view(User $user, ProductTag $tag): bool
    {
        return $user->hasPermission('product_tags.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('product_tags.create');
    }

    public function update(User $user, ProductTag $tag): bool
    {
        return $user->hasPermission('product_tags.edit');
    }

    public function delete(User $user, ProductTag $tag): bool
    {
        return $user->hasPermission('product_tags.delete');
    }
}
