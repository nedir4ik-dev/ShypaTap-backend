<?php
namespace App\Console\Commands;

use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\DoctorProfile;
use App\Models\Review;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PurgeExpiredTrash extends Command
{
    protected $signature = 'shypatap:purge-trash';
    protected $description = '90 günden köne Trash ýazgylaryny hemişelik pozýar (töleg taryhyny saklaýar).';

    public function handle(): int
    {
        $cutoff = now()->subDays(90);
        $models = [Review::class, Appointment::class, DoctorProfile::class, Clinic::class, User::class];
        foreach ($models as $model) {
            $model::onlyTrashed()->where('deleted_at','<=',$cutoff)->orderBy('id')->chunkById(100, function ($rows) use ($model) {
                foreach ($rows as $row) {
                    try {
                        // Financial records must remain. Remove patient-identifying data from
                        // old patient accounts that are still referenced by retained appointments.
                        if ($model === User::class && Appointment::withTrashed()->where('patient_id', $row->id)->exists()) {
                            if ($row->name !== 'Pozulan ulanyjy #' . $row->id) {
                                if ($row->avatar_path) {
                                    \Illuminate\Support\Facades\Storage::disk('public')->delete($row->avatar_path);
                                }
                                $row->forceFill([
                                    'name' => 'Pozulan ulanyjy #' . $row->id,
                                    'email' => 'deleted-' . $row->id . '-' . Str::random(12) . '@invalid.local',
                                    'phone' => null,
                                    'avatar_path' => null,
                                    'password' => Str::random(64),
                                    'is_active' => false,
                                ])->save();
                                // AI chat contains potentially sensitive symptom information.
                                if (Schema::hasTable('ai_conversations')) {
                                    DB::table('ai_conversations')->where('user_id', $row->id)->delete();
                                }
                                foreach (['ai_consents', 'ai_daily_usages', 'ai_user_limits'] as $table) {
                                    if (Schema::hasTable($table)) DB::table($table)->where('user_id', $row->id)->delete();
                                }
                            }
                            continue;
                        }

                        // Payment rows reference appointments with RESTRICT. Keep the financial
                        // shell, but remove free-text/patient contact details after retention.
                        if ($model === Appointment::class && $row->payment()->exists()) {
                            $row->forceFill([
                                'reason' => null,
                                'notes' => null,
                                'patient_phone' => null,
                            ])->save();
                            continue;
                        }

                        if ($model === DoctorProfile::class && Appointment::withTrashed()->where('doctor_profile_id', $row->id)->exists()) continue;
                        $row->forceDelete();
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }
            });
        }
        return self::SUCCESS;
    }
}
