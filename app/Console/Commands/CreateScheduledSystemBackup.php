<?php

namespace App\Console\Commands;

use App\Services\SystemBackupService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class CreateScheduledSystemBackup extends Command
{
    protected $signature = 'shypatap:backup-scheduled';
    protected $description = 'Create a scheduled encrypted system backup when due';

    public function handle(SystemBackupService $service): int
    {
        $settings = DB::table('system_backup_settings')->first();
        if (!$settings || !$settings->enabled) return self::SUCCESS;
        $now = now();
        if ($now->format('H:i') !== substr((string) $settings->run_at, 0, 5)) return self::SUCCESS;
        $due = match ($settings->frequency) {
            'weekly' => $now->dayOfWeek === 1,
            'monthly' => $now->day === 1,
            default => true,
        };
        if (!$due || ($settings->last_run_at && \Illuminate\Support\Carbon::parse($settings->last_run_at)->isSameDay($now))) return self::SUCCESS;
        try {
            $service->create(null, 'scheduled');
            DB::table('system_backup_settings')->where('id', $settings->id)->update(['last_run_at' => now(), 'updated_at' => now()]);
            $this->info('Scheduled backup completed.');
            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }
    }
}
