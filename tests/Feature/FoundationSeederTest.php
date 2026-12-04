<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Product;
use App\Models\Role;
use App\Models\Specialty;
use App\Models\User;
use Database\Seeders\FoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoundationSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_foundation_seeding_is_repeatable_and_does_not_create_operational_records(): void
    {
        $this->seed(FoundationSeeder::class);
        $this->seed(FoundationSeeder::class);

        $this->assertDatabaseHas('roles', [
            'key' => 'super_admin',
            'scope' => 'platform',
        ]);
        $this->assertDatabaseHas('permissions', ['key' => 'institutions.review']);
        $this->assertDatabaseHas('specialties', ['code' => 'SOFTWARE-ENGINEERING']);
        $this->assertDatabaseHas('products', ['key' => 'hnd_exam_prep']);

        self::assertSame(1, Role::query()->where('key', 'super_admin')->count());
        self::assertSame(21, Permission::query()->count());
        self::assertSame(6, Specialty::query()->count());
        self::assertSame(3, Product::query()->count());
        self::assertSame(0, User::query()->count());
        self::assertDatabaseCount('institutions', 0);
        self::assertDatabaseCount('orders', 0);
    }
}
