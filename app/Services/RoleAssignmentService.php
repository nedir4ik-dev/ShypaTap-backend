<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RoleAssignmentService
{
    public function assignDefault(User $user): void
    {
        $slug = strtolower((string) $user->role);
        if ($slug === 'super_admin') $slug = 'superadmin';
        $roleId = Role::where('slug', $slug)->value('id');
        if (! $roleId) return;

        DB::table('user_roles')->updateOrInsert(
            ['user_id' => $user->id, 'role_id' => $roleId, 'clinic_id' => null],
            ['created_at' => now(), 'updated_at' => now()]
        );
    }

    public function replaceRoles(User $user, string $slug, ?int $clinicId = null): void
    {
        $slug = strtolower($slug) === 'super_admin' ? 'superadmin' : strtolower($slug);
        $role = Role::where('slug', $slug)->firstOrFail();
        DB::transaction(function () use ($user, $role, $clinicId, $slug) {
            DB::table('user_roles')->where('user_id', $user->id)->delete();
            DB::table('user_roles')->insert([
                'user_id' => $user->id,
                'role_id' => $role->id,
                'clinic_id' => $clinicId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $user->forceFill(['role' => $slug])->save();
        });
    }
}
