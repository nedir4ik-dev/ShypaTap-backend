<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('activity_logs')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                foreach (
                    [
                        'event_source' => fn() => $table->string('event_source', 20)->default('backend')->index(),
                        'user_name' => fn() => $table->string('user_name')->nullable(),
                        'user_email' => fn() => $table->string('user_email')->nullable()->index(),
                        'user_role' => fn() => $table->string('user_role', 80)->nullable()->index(),
                        'page_url' => fn() => $table->text('page_url')->nullable(),
                        'browser' => fn() => $table->string('browser', 120)->nullable(),
                        'operating_system' => fn() => $table->string('operating_system', 120)->nullable(),
                        'device' => fn() => $table->string('device', 80)->nullable(),
                        'country' => fn() => $table->string('country', 120)->nullable(),
                        'region' => fn() => $table->string('region', 120)->nullable(),
                        'city' => fn() => $table->string('city', 120)->nullable(),
                        'latitude' => fn() => $table->decimal('latitude', 10, 7)->nullable(),
                        'longitude' => fn() => $table->decimal('longitude', 10, 7)->nullable(),
                        'session_key' => fn() => $table->string('session_key', 100)->nullable()->index(),
                        'status_code' => fn() => $table->unsignedSmallInteger('status_code')->nullable(),
                        'duration_ms' => fn() => $table->unsignedInteger('duration_ms')->nullable(),
                    ] as $column => $definition
                ) {
                    if (! Schema::hasColumn('activity_logs', $column)) $definition();
                }
            });
        }
        if (! Schema::hasTable('activity_log_settings')) {
            Schema::create('activity_log_settings', function (Blueprint $table) {
                $table->id();
                $table->string('retention_period')->default('1_month');
                $table->timestamps();
            });
            DB::table('activity_log_settings')->insert(['retention_period' => '1_month', 'created_at' => now(), 'updated_at' => now()]);
        }

        // Normalize legacy values from the first Activity Logs release.
        if (Schema::hasTable('activity_log_settings')) {
            DB::table('activity_log_settings')->whereNotIn('retention_period', ['1_hour', '1_day', '1_week', '1_month', 'all'])->update(['retention_period' => '1_month', 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_log_settings');
        // Keep audit columns on rollback to avoid destructive data loss.
    }
};
