<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql' && Schema::hasTable('appointments')) {
            DB::statement('ALTER TABLE appointments DROP CONSTRAINT IF EXISTS appointments_no_overlapping_active');
        }
    }

    public function down(): void
    {
        // Intentionally do not recreate the old constraint: it compares local wall-clock
        // timestamps across clinics and can reject valid bookings in different timezones.
        // AppointmentAvailabilityService performs the overlap check after UTC conversion.
    }
};
