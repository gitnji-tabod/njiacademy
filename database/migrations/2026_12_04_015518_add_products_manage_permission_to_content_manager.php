<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('permissions')->updateOrInsert(
            ['key' => 'products.manage'],
            [
                'name' => 'Manage exam preparation products',
                'description' => 'Manage HND exam preparation packages and catalogue pricing.',
                'updated_at' => now(),
                'created_at' => now(),
            ],
        );

        $roleId = DB::table('roles')->where('key', 'content_manager')->value('id');
        $permissionId = DB::table('permissions')->where('key', 'products.manage')->value('id');

        if ($roleId !== null && $permissionId !== null) {
            DB::table('role_permissions')->insertOrIgnore([
                'role_id' => $roleId,
                'permission_id' => $permissionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $permissionId = DB::table('permissions')->where('key', 'products.manage')->value('id');
        $roleId = DB::table('roles')->where('key', 'content_manager')->value('id');

        if ($permissionId === null) {
            return;
        }

        if ($roleId !== null) {
            DB::table('role_permissions')
                ->where('role_id', $roleId)
                ->where('permission_id', $permissionId)
                ->delete();
        }

        if (! DB::table('role_permissions')->where('permission_id', $permissionId)->exists()) {
            DB::table('permissions')->where('id', $permissionId)->delete();
        }
    }
};
