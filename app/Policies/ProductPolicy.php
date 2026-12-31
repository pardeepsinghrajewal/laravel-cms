<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('products.view')
            || $user->hasPermission('products.view_own');
    }

    public function view(User $user, Product $product): bool
    {
        return $user->hasPermission('products.view')
            || ($user->hasPermission('products.view_own') && $product->user_id === $user->getKey());
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('products.create');
    }

    public function update(User $user, Product $product): bool
    {
        return $user->hasPermission('products.edit')
            || ($user->hasPermission('products.edit_own') && $product->user_id === $user->getKey());
    }

    public function publish(User $user): bool
    {
        return $user->hasPermission('products.publish');
    }

    public function unpublish(User $user): bool
    {
        return $user->hasPermission('products.unpublish');
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->hasPermission('products.delete')
            || ($user->hasPermission('products.delete_own') && $product->user_id === $user->getKey());
    }
}
