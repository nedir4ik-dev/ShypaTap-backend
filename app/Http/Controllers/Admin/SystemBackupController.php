<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemBackup;
use App\Services\SystemBackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class SystemBackupController extends Controller
{
    private function guard(): void { abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Backup dolandyryşy diňe SuperAdmin üçin elýeterli.'); }

    public function index()
    {
        $this->guard();
        $backups = SystemBackup::latest()->paginate(15);
        $settings = DB::table('system_backup_settings')->first();
        return view('admin.backups.index', compact('backups', 'settings'));
    }

    public function store(Request $request, SystemBackupService $service)
    {
        $this->guard();
        try {
            $backup = $service->create($request->user()->id, 'manual');
            return redirect()->route('admin.backups.index')->with('success', 'Backup üstünlikli döredildi: #'.$backup->id);
        } catch (Throwable $e) {
            Log::error('Manual backup request failed', ['exception' => $e]);
            return redirect()->route('admin.backups.index')->withErrors(['backup' => 'Backup döredilmedi: '.$e->getMessage()]);
        }
    }

    public function updateSettings(Request $request, SystemBackupService $service)
    {
        $this->guard();
        $data = $request->validate([
            'enabled' => ['nullable', 'boolean'], 'frequency' => ['required', 'in:daily,weekly,monthly'],
            'run_at' => ['required', 'date_format:H:i'], 'retention_count' => ['required', 'integer', 'min:1', 'max:100'],
        ]);
        DB::table('system_backup_settings')->where('id', 1)->update([
            'enabled' => $request->boolean('enabled'), 'frequency' => $data['frequency'],
            'run_at' => $data['run_at'].':00', 'retention_count' => $data['retention_count'], 'updated_at' => now(),
        ]);
        $service->applyRetention();
        return back()->with('success', 'Backup sazlamalary ýatda saklandy.');
    }

    public function download(SystemBackup $backup, SystemBackupService $service)
    {
        $this->guard();
        abort_unless($backup->status === 'completed', 404);
        return response()->download($service->filePath($backup), $backup->filename, ['Content-Type' => 'application/octet-stream']);
    }

    public function restore(Request $request, SystemBackup $backup, SystemBackupService $service)
    {
        $this->guard();
        $request->validate(['confirm_restore' => ['required', 'accepted']]);
        abort_unless($backup->status === 'completed', 422, 'Diňe üstünlikli backup dikeldilip bilner.');
        try {
            $service->restore($backup);
            return redirect()->route('admin.backups.index')->with('success', 'Restore tamamlandy. Dikeltmezden öňki database hem aýratyn backup edildi.');
        } catch (Throwable $e) {
            Log::critical('System restore failed', ['backup_id' => $backup->id, 'exception' => $e]);
            return back()->withErrors(['restore' => 'Restore şowsuz: '.$e->getMessage()]);
        }
    }

    public function destroy(SystemBackup $backup)
    {
        $this->guard();
        $path = storage_path('app/private/system-backups/'.$backup->filename);
        if (is_file($path)) @unlink($path);
        $backup->delete();
        return back()->with('success', 'Backup pozuldy.');
    }
}
