<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogWriter
{
    public function write(Request $request, string $event, string $source = 'backend', array $extra = []): void
    {
        $user = $request->user();
        $ua = substr((string) $request->userAgent(), 0, 1500);
        [$browser, $os, $device] = $this->parseAgent($ua);
        $route = $request->route();
        $params = $route?->parameters() ?? [];
        $first = reset($params);
        $subjectId = is_numeric($first) ? (int) $first : (is_object($first) && isset($first->id) ? (int) $first->id : null);
        $subjectType = $first ? (is_object($first) ? class_basename($first) : array_key_first($params)) : null;
        ActivityLog::create(array_merge([
            'actor_user_id' => $user?->id,
            'event' => substr($event, 0, 120),
            'event_source' => $source,
            'user_name' => $user?->name,
            'user_email' => $user?->email,
            'user_role' => $user?->role,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'route_name' => $route?->getName(),
            'method' => $request->method(),
            'page_url' => substr((string) ($extra['metadata']['page_url'] ?? $request->fullUrl()), 0, 2000),
            'ip_address' => $request->ip(),
            'user_agent' => $ua,
            'browser' => $browser,
            'operating_system' => $os,
            'device' => $device,
            'session_key' => $request->hasSession() ? $request->session()->getId() : null,
            'status_code' => $extra['status_code'] ?? null,
            'duration_ms' => $extra['duration_ms'] ?? null,
            'latitude' => $extra['latitude'] ?? null,
            'longitude' => $extra['longitude'] ?? null,
            'metadata' => $extra['metadata'] ?? null,
            'created_at' => now(),
        ], array_intersect_key($extra, array_flip(['country', 'region', 'city', 'user_email']))));
    }

    private function parseAgent(string $ua): array
    {
        $browser = 'Unknown';
        foreach (['Edg' => 'Edge', 'OPR' => 'Opera', 'Chrome' => 'Chrome', 'Firefox' => 'Firefox', 'Safari' => 'Safari'] as $needle => $name) {
            if (str_contains($ua, $needle . '/')) {
                $browser = $name . ' ' . (preg_match('/' . preg_quote($needle, '/') . '\/([0-9.]+)/', $ua, $m) ? $m[1] : '');
                break;
            }
        }
        $os = str_contains($ua, 'Windows') ? 'Windows' : (str_contains($ua, 'Mac OS') ? 'macOS' : (str_contains($ua, 'Android') ? 'Android' : (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') ? 'iOS' : (str_contains($ua, 'Linux') ? 'Linux' : 'Unknown'))));
        $device = preg_match('/Mobile|Android|iPhone/i', $ua) ? 'Mobile' : (str_contains($ua, 'iPad') ? 'Tablet' : 'Desktop');
        return [$browser, $os, $device];
    }
}
