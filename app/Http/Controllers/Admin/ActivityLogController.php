<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\ActivityLogWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ActivityLogController extends Controller
{
    public function track(Request $request, ActivityLogWriter $writer)
    {
        $data = $request->validate([
            'event' => ['required', 'string', 'max:120'],
            'page_url' => ['nullable', 'string', 'max:2000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'metadata_label' => ['nullable', 'string', 'max:120'],
        ]);

        $writer->write($request, 'frontend.' . $data['event'], 'frontend', [
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'status_code' => 200,
            'metadata' => ['page_url' => $data['page_url'] ?? null, 'capture' => 'spa', 'label' => $data['metadata_label'] ?? null],
        ]);

        return response()->json(['ok' => true]);
    }

    public function index(Request $request)
    {
        $logs = ActivityLog::query()->with('actor:id,name,email')
            ->when($request->filled('q'), fn($q) => $q->where(fn($w) => $w
                ->where('user_name', 'ilike', '%' . $request->q . '%')
                ->orWhere('user_email', 'ilike', '%' . $request->q . '%')
                ->orWhere('event', 'ilike', '%' . $request->q . '%')
                ->orWhere('ip_address', 'ilike', '%' . $request->q . '%')))
            ->when($request->filled('role'), fn($q) => $q->where('user_role', $request->role))
            ->when($request->filled('source'), fn($q) => $q->where('event_source', $request->source))
            ->when($request->filled('from'), fn($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->filled('to'), fn($q) => $q->whereDate('created_at', '<=', $request->to))
            ->latest('created_at')->paginate(40)->withQueryString();

        $roles = ActivityLog::query()->whereNotNull('user_role')->distinct()->orderBy('user_role')->pluck('user_role');
        $settings = DB::table('activity_log_settings')->first();
        return view('admin.activity-logs.index', compact('logs', 'roles', 'settings'));
    }

    public function show(ActivityLog $activityLog)
    {
        return view('admin.activity-logs.show', ['log' => $activityLog->load('actor:id,name,email')]);
    }

    public function retention(Request $request)
    {
        $data = $request->validate(['retention_period' => ['required', Rule::in(['1_hour', '1_day', '1_week', '1_month', 'all'])]]);
        DB::table('activity_log_settings')->updateOrInsert(['id' => 1], [
            'retention_period' => $data['retention_period'],
            'updated_at' => now(),
            'created_at' => now(),
        ]);
        return back()->with('status', 'Saklama möhleti täzelendi.');
    }

    public function purge(Request $request)
    {
        $data = $request->validate(['scope' => ['required', Rule::in(['expired', 'all'])]]);
        if ($data['scope'] === 'all') {
            $deleted = ActivityLog::query()->delete();
            return back()->with('status', $deleted . ' sany ýazgy doly pozuldy.');
        }

        $period = DB::table('activity_log_settings')->value('retention_period') ?? '1_month';
        if ($period === 'all') return back()->with('status', 'Saklama möhleti “Hemişelik”. Pozmak üçin “Ähli ýazgylary poz” amalyny ulanyň.');
        $cutoff = match ($period) {
            '1_hour' => now()->subHour(),
            '1_day' => now()->subDay(),
            '1_week' => now()->subWeek(),
            default => now()->subMonth(),
        };
        $deleted = ActivityLog::where('created_at', '<', $cutoff)->delete();
        return back()->with('status', $deleted . ' sany köne ýazgy pozuldy.');
    }
}
