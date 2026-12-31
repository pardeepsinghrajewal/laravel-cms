<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            // Dashboard
            ['name' => 'View dashboard', 'slug' => 'dashboard.view'],

            // Posts
            ['name' => 'View all posts', 'slug' => 'posts.view'],
            ['name' => 'View own posts', 'slug' => 'posts.view_own'],
            ['name' => 'Create posts', 'slug' => 'posts.create'],
            ['name' => 'Edit any post', 'slug' => 'posts.edit'],
            ['name' => 'Edit own posts', 'slug' => 'posts.edit_own'],
            ['name' => 'Delete any post', 'slug' => 'posts.delete'],
            ['name' => 'Delete own posts', 'slug' => 'posts.delete_own'],
            ['name' => 'Publish posts', 'slug' => 'posts.publish'],
            ['name' => 'Unpublish posts', 'slug' => 'posts.unpublish'],
            ['name' => 'Schedule posts', 'slug' => 'posts.schedule'],
            ['name' => 'Restore deleted posts', 'slug' => 'posts.restore'],
            ['name' => 'Permanently delete posts', 'slug' => 'posts.force_delete'],

            // Categories
            ['name' => 'View categories', 'slug' => 'categories.view'],
            ['name' => 'Create categories', 'slug' => 'categories.create'],
            ['name' => 'Edit categories', 'slug' => 'categories.edit'],
            ['name' => 'Delete categories', 'slug' => 'categories.delete'],
            ['name' => 'Permanently delete categories', 'slug' => 'categories.force_delete'],

            // Tags
            ['name' => 'View tags', 'slug' => 'tags.view'],
            ['name' => 'Create tags', 'slug' => 'tags.create'],
            ['name' => 'Edit tags', 'slug' => 'tags.edit'],
            ['name' => 'Delete tags', 'slug' => 'tags.delete'],

            // Products
            ['name' => 'View all products', 'slug' => 'products.view'],
            ['name' => 'View own products', 'slug' => 'products.view_own'],
            ['name' => 'Create products', 'slug' => 'products.create'],
            ['name' => 'Edit any product', 'slug' => 'products.edit'],
            ['name' => 'Edit own products', 'slug' => 'products.edit_own'],
            ['name' => 'Delete any product', 'slug' => 'products.delete'],
            ['name' => 'Delete own products', 'slug' => 'products.delete_own'],
            ['name' => 'Publish products', 'slug' => 'products.publish'],
            ['name' => 'Unpublish products', 'slug' => 'products.unpublish'],
            ['name' => 'Restore deleted products', 'slug' => 'products.restore'],
            ['name' => 'Permanently delete products', 'slug' => 'products.force_delete'],

            // Product categories
            ['name' => 'View product categories', 'slug' => 'product_categories.view'],
            ['name' => 'Create product categories', 'slug' => 'product_categories.create'],
            ['name' => 'Edit product categories', 'slug' => 'product_categories.edit'],
            ['name' => 'Delete product categories', 'slug' => 'product_categories.delete'],
            ['name' => 'Permanently delete product categories', 'slug' => 'product_categories.force_delete'],

            // Product tags
            ['name' => 'View product tags', 'slug' => 'product_tags.view'],
            ['name' => 'Create product tags', 'slug' => 'product_tags.create'],
            ['name' => 'Edit product tags', 'slug' => 'product_tags.edit'],
            ['name' => 'Delete product tags', 'slug' => 'product_tags.delete'],

            // Pages
            ['name' => 'View all pages', 'slug' => 'pages.view'],
            ['name' => 'View own pages', 'slug' => 'pages.view_own'],
            ['name' => 'Create pages', 'slug' => 'pages.create'],
            ['name' => 'Edit any page', 'slug' => 'pages.edit'],
            ['name' => 'Edit own pages', 'slug' => 'pages.edit_own'],
            ['name' => 'Delete any page', 'slug' => 'pages.delete'],
            ['name' => 'Delete own pages', 'slug' => 'pages.delete_own'],
            ['name' => 'Publish pages', 'slug' => 'pages.publish'],
            ['name' => 'Unpublish pages', 'slug' => 'pages.unpublish'],
            ['name' => 'Restore deleted pages', 'slug' => 'pages.restore'],
            ['name' => 'Permanently delete pages', 'slug' => 'pages.force_delete'],

            // Comments
            ['name' => 'View comments', 'slug' => 'comments.view'],
            ['name' => 'View own comments', 'slug' => 'comments.view_own'],
            ['name' => 'Submit comments', 'slug' => 'comments.create'],
            ['name' => 'Edit any comment', 'slug' => 'comments.edit'],
            ['name' => 'Edit own comments', 'slug' => 'comments.edit_own'],
            ['name' => 'Approve comments', 'slug' => 'comments.approve'],
            ['name' => 'Unapprove comments', 'slug' => 'comments.unapprove'],
            ['name' => 'Delete any comment', 'slug' => 'comments.delete'],
            ['name' => 'Delete own comments', 'slug' => 'comments.delete_own'],
            ['name' => 'Restore deleted comments', 'slug' => 'comments.restore'],
            ['name' => 'Permanently delete comments', 'slug' => 'comments.force_delete'],

            // Media
            ['name' => 'View media library', 'slug' => 'media.view'],
            ['name' => 'Upload files', 'slug' => 'media.upload'],
            ['name' => 'Edit media information', 'slug' => 'media.edit'],
            ['name' => 'Delete any media', 'slug' => 'media.delete'],
            ['name' => 'Delete own uploads', 'slug' => 'media.delete_own'],

            // Users
            ['name' => 'View users', 'slug' => 'users.view'],
            ['name' => 'Create users', 'slug' => 'users.create'],
            ['name' => 'Edit users', 'slug' => 'users.edit'],
            ['name' => 'Delete users', 'slug' => 'users.delete'],
            ['name' => 'Activate users', 'slug' => 'users.activate'],
            ['name' => 'Deactivate users', 'slug' => 'users.deactivate'],
            ['name' => 'Assign roles to users', 'slug' => 'users.assign_roles'],

            // Roles and permissions
            ['name' => 'View roles', 'slug' => 'roles.view'],
            ['name' => 'Create roles', 'slug' => 'roles.create'],
            ['name' => 'Edit roles', 'slug' => 'roles.edit'],
            ['name' => 'Delete roles', 'slug' => 'roles.delete'],
            ['name' => 'View permissions', 'slug' => 'permissions.view'],
            ['name' => 'Assign permissions to roles', 'slug' => 'permissions.assign'],

            // Settings
            ['name' => 'View settings', 'slug' => 'settings.view'],
            ['name' => 'Update settings', 'slug' => 'settings.edit'],

        ] as $permission) {
            Permission::query()->updateOrCreate(
                ['slug' => $permission['slug']],
                [
                    'name' => $permission['name'],
                    'description' => $permission['name'],
                ],
            );
        }
    }
}
