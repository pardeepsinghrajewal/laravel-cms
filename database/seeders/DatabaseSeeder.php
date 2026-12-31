<?php

namespace Database\Seeders;

use App\Enums\UserStatus;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(RolePermissionSeeder::class);

        foreach ([
            ['name' => 'Super Admin', 'email' => 'super@test.com', 'role' => 'super-admin'],
            ['name' => 'Admin', 'email' => 'admin@test.com', 'role' => 'admin'],
            ['name' => 'Editor', 'email' => 'editor@test.com', 'role' => 'editor'],
            ['name' => 'Author', 'email' => 'author@test.com', 'role' => 'author'],
            ['name' => 'Contributor', 'email' => 'contributor@test.com', 'role' => 'contributor'],
            ['name' => 'Subscriber', 'email' => 'subscriber@test.com', 'role' => 'subscriber'],
        ] as $testUser) {
            $this->createTestUser($testUser['name'], $testUser['email'], $testUser['role']);
        }

        $this->call(PostSeeder::class);
        $this->call(ProductCategorySeeder::class);
        $this->call(ProductTagSeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(CommentSeeder::class);
    }

    private function createTestUser(string $name, string $email, string $roleSlug): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => '1234',
                'email_verified_at' => now(),
                'status' => UserStatus::Active->value,
            ],
        );

        $role = Role::query()->where('slug', $roleSlug)->firstOrFail();

        $user->roles()->syncWithoutDetaching([$role->getKey()]);
    }
}
