<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('system_backups', function (Blueprint $table) {
            $table->id();
            $table->string('filename')->unique();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->unsignedInteger('duration_ms')->nullable();
            $table->string('status', 24)->default('completed');
            $table->string('type', 24)->default('manual');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });

        Schema::create('system_backup_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('enabled')->default(false);
            $table->string('frequency', 20)->default('daily');
            $table->time('run_at')->default('02:00:00');
            $table->unsignedSmallInteger('retention_count')->default(10);
            $table->timestamp('last_run_at')->nullable();
            $table->timestamps();
        });
        DB::table('system_backup_settings')->insert([
            'enabled' => false, 'frequency' => 'daily', 'run_at' => '02:00:00',
            'retention_count' => 10, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('system_backup_settings');
        Schema::dropIfExists('system_backups');
    }
};
