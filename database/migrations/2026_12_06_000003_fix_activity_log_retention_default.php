<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('activity_log_settings')) {
            DB::table('activity_log_settings')
                ->whereNotIn('retention_period', ['1_hour', '1_day', '1_week', '1_month', 'all'])
                ->update(['retention_period' => '1_month', 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        // No rollback: normalizing an invalid legacy value is intentionally permanent.
    }
};
