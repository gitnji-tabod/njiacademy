<?php

namespace Tests\Feature\Manager\Concerns;

use App\Models\PlatformRoleAssignment;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\FoundationSeeder;

trait CreatesManagerAccounts
{
    protected function createContentManager(): User
    {
        $this->seed(FoundationSeeder::class);

        $manager = User::factory()->create();
        $role = Role::query()->where('key', 'content_manager')->firstOrFail();

        PlatformRoleAssignment::query()->create([
            'user_id' => $manager->id,
            'role_id' => $role->id,
        ]);

        return $manager;
    }
}
