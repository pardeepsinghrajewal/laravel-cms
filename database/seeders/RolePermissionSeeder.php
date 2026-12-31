<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = Permission::query()->pluck('id', 'slug');
        $allSlugs = $permissions->keys()->all();

        $roles = [
            'super-admin' => $allSlugs,
            'admin' => array_values(array_filter(
                $allSlugs,
                fn (string $slug): bool => ! str_starts_with($slug, 'roles.')
                    && ! str_starts_with($slug, 'permissions.'),
            )),
            'editor' => $this->slugsForModules($permissions, [
                'posts', 'categories', 'tags', 'products', 'product_categories', 'product_tags',
                'pages', 'comments', 'media',
            ], ['dashboard.view', 'users.view']),
            'author' => [
                'dashboard.view',
                'posts.view_own', 'posts.create', 'posts.edit_own', 'posts.delete_own',
                'categories.view',
                'products.view',
                'product_categories.view',
                'pages.view',
                'comments.view',
                'media.view', 'media.upload', 'media.delete_own',
            ],
            'contributor' => [
                'dashboard.view',
                'posts.view_own', 'posts.create', 'posts.edit_own',
                'categories.view',
                'comments.view',
                'media.view', 'media.upload', 'media.delete_own',
            ],
            'subscriber' => [
                'dashboard.view',
                'comments.create', 'comments.view_own',
            ],
        ];

        foreach ($roles as $roleSlug => $permissionSlugs) {
            $permissionIds = collect($permissionSlugs)
                ->map(fn (string $slug) => $permissions->get($slug))
                ->filter()
                ->all();

            Role::query()
                ->where('slug', $roleSlug)
                ->firstOrFail()
                ->permissions()
                ->sync($permissionIds);
        }
    }

    /**
     * Get permission slugs for all permissions in the given modules.
     *
     * @param  Collection<string, int>  $permissions
     * @param  array<int, string>  $modules
     * @param  array<int, string>  $additionalSlugs
     * @return array<int, string>
     */
    private function slugsForModules(Collection $permissions, array $modules, array $additionalSlugs = []): array
    {
        return $permissions->keys()
            ->filter(function (string $slug) use ($modules, $additionalSlugs): bool {
                foreach ($modules as $module) {
                    if (str_starts_with($slug, $module.'.')) {
                        return true;
                    }
                }

                return in_array($slug, $additionalSlugs, true);
            })
            ->values()
            ->all();
    }
}
