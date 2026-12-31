<?php

namespace App\Policies;

use App\Models\ProductCategory;
use App\Models\User;

class ProductCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('product_categories.view');
    }

    public function view(User $user, ProductCategory $category): bool
    {
        return $user->hasPermission('product_categories.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('product_categories.create');
    }

    public function update(User $user, ProductCategory $category): bool
    {
        return $user->hasPermission('product_categories.edit');
    }

    public function delete(User $user, ProductCategory $category): bool
    {
        return $user->hasPermission('product_categories.delete');
    }
}
