<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_role_grants_all_permissions_even_when_legacy_role_is_out_of_sync(): void
    {
        $role = Role::create(['name' => 'SuperAdmin', 'slug' => 'superadmin', 'is_system' => true]);
        Permission::create(['name' => 'activity_logs.view', 'group' => 'activity_logs']);
        $user = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $user->roles()->attach($role->id);
        $this->assertTrue($user->isSuperAdmin());
        $this->assertTrue($user->hasPermission('activity_logs.view'));
    }

    public function test_admin_is_not_superadmin_by_default(): void
    {
        Role::create(['name' => 'Admin', 'slug' => 'admin', 'is_system' => true]);
        $user = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->assertFalse($user->isSuperAdmin());
    }
}
