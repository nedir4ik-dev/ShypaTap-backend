<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('event', 120)->index();
                $table->string('event_source', 20)->default('backend')->index();
                $table->string('user_name')->nullable();
                $table->string('user_email')->nullable()->index();
                $table->string('user_role', 80)->nullable()->index();
                $table->text('page_url')->nullable();
                $table->string('browser', 120)->nullable();
                $table->string('operating_system', 120)->nullable();
                $table->string('device', 80)->nullable();
                $table->string('country', 120)->nullable();
                $table->string('region', 120)->nullable();
                $table->string('city', 120)->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->string('session_key', 100)->nullable()->index();
                $table->unsignedSmallInteger('status_code')->nullable();
                $table->unsignedInteger('duration_ms')->nullable();
                $table->string('subject_type', 160)->nullable();
                $table->unsignedBigInteger('subject_id')->nullable();
                $table->string('route_name', 180)->nullable();
                $table->string('method', 12)->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('created_at')->useCurrent()->index();
                $table->index(['subject_type', 'subject_id']);
            });
        }

        if (! Schema::hasTable('activity_log_settings')) {
            Schema::create('activity_log_settings', function (Blueprint $table) {
                $table->id();
                $table->string('retention_period')->default('30_days');
                $table->boolean('gps_enabled')->default(true);
                $table->timestamps();
            });
            DB::table('activity_log_settings')->insert(['retention_period' => '1_month', 'gps_enabled' => true, 'created_at' => now(), 'updated_at' => now()]);
        }

        if (Schema::hasTable('permissions') && Schema::hasTable('roles') && Schema::hasTable('permission_role')) {
            DB::table('permissions')->updateOrInsert(['name' => 'activity_logs.view'], [
                'group' => 'activity_logs',
                'description' => 'Admin hereketleriniň taryhyny görmek',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $permissionId = DB::table('permissions')->where('name', 'activity_logs.view')->value('id');
            $superRoleId = DB::table('roles')->where('slug', 'superadmin')->value('id');
            if ($permissionId && $superRoleId) DB::table('permission_role')->updateOrInsert(
                ['role_id' => $superRoleId, 'permission_id' => $permissionId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        // Promote the existing seeded account without changing its password or profile.
        if (Schema::hasTable('users') && Schema::hasTable('roles') && Schema::hasTable('user_roles')) {
            $user = DB::table('users')->where('email', 'admin@sypatap.test')->first();
            $role = DB::table('roles')->where('slug', 'superadmin')->first();
            if ($user && $role) {
                DB::table('users')->where('id', $user->id)->update(['role' => 'superadmin', 'updated_at' => now()]);
                DB::table('user_roles')->where('user_id', $user->id)->delete();
                DB::table('user_roles')->insert([
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                    'clinic_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Keep the promoted account's privilege change on rollback to avoid accidental lockout.
        Schema::dropIfExists('activity_log_settings');
        Schema::dropIfExists('activity_logs');
    }
};
