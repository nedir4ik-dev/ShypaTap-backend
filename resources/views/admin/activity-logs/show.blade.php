@extends('layouts.app')
@section('title', 'Activity Log maglumatlary')
@section('content')
@php
$deviceName = strtolower(trim($log->device ?? ''));
$browserName = strtolower(trim($log->browser ?? ''));
$osName = strtolower(trim($log->operating_system ?? ''));
$deviceIcon = match (true) {
str_contains($deviceName, 'iphone'),
str_contains($deviceName, 'phone'),
str_contains($deviceName, 'mobile') => 'ti-device-mobile',
str_contains($deviceName, 'ipad'),
str_contains($deviceName, 'tablet') => 'ti-device-tablet',
str_contains($deviceName, 'laptop'),
str_contains($deviceName, 'notebook') => 'ti-device-laptop',
str_contains($deviceName, 'desktop'),
str_contains($deviceName, 'pc'),
str_contains($deviceName, 'computer') => 'ti-device-desktop',
default => 'ti-devices',
};
$browserIcon = match (true) {
str_contains($browserName, 'chromium'),
str_contains($browserName, 'chrome') => 'ti-brand-chrome',
str_contains($browserName, 'firefox') => 'ti-brand-firefox',
str_contains($browserName, 'safari') => 'ti-brand-safari',
str_contains($browserName, 'edge') => 'ti-brand-edge',
str_contains($browserName, 'opera') => 'ti-brand-opera',
str_contains($browserName, 'brave') => 'ti-shield-check',
str_contains($browserName, 'vivaldi') => 'ti-world',
str_contains($browserName, 'samsung') => 'ti-device-mobile',
default => 'ti-world',
};
$osIcon = match (true) {
str_contains($osName, 'windows') => 'ti-brand-windows',
str_contains($osName, 'macos'),
str_contains($osName, 'mac os'),
str_contains($osName, 'iphone'),
str_contains($osName, 'ipad'),
preg_match('/\bios\b/i', $osName) === 1,
str_contains($osName, 'apple') => 'ti-brand-apple',
str_contains($osName, 'android') => 'ti-brand-android',
str_contains($osName, 'ubuntu') => 'ti-brand-ubuntu',
str_contains($osName, 'linux') => 'ti-brand-linux',
default => 'ti-device-desktop',
};
$statusCode = (int) ($log->status_code ?? 0);
$statusIcon = match (true) {
$statusCode >= 200 && $statusCode < 300=> 'ti-circle-check',
    $statusCode >= 300 && $statusCode < 400=> 'ti-arrow-forward',
        $statusCode >= 400 && $statusCode < 500=> 'ti-alert-circle',
            $statusCode >= 500 && $statusCode < 600=> 'ti-circle-x',
                default => 'ti-info-circle',
                };
                $methodIcon = match (strtoupper($log->method ?? '')) {
                'GET' => 'ti-download',
                'POST' => 'ti-send',
                'PUT', 'PATCH' => 'ti-edit',
                'DELETE' => 'ti-trash',
                default => 'ti-world',
                };
                $groups = [
                [
                'title' => 'Ulanyjy maglumatlary',
                'icon' => 'ti-user-circle',
                'color' => 'sky',
                'fields' => [
                ['Ulanyjy', $log->user_name, 'ti-user'],
                ['Email', $log->user_email, 'ti-mail'],
                ['Rol', $log->user_role, 'ti-shield-check'],
                ['Ulanyjy ID', $log->actor_user_id, 'ti-fingerprint'],
                ],
                ],
                [
                'title' => 'Hereket maglumatlary',
                'icon' => 'ti-activity',
                'color' => 'violet',
                'fields' => [
                ['Waka', $log->event, 'ti-bolt'],
                ['Çeşme', $log->event_source, 'ti-database'],
                ['Route', $log->route_name, 'ti-route'],
                ['HTTP Method', $log->method, $methodIcon],
                ['Sahypa / URL', $log->page_url, 'ti-link'],
                ['Netije kody', $log->status_code, $statusIcon],
                ['Dowamlylygy', $log->duration_ms !== null ? $log->duration_ms . ' ms' : null, 'ti-stopwatch'],
                ],
                ],
                [
                'title' => 'Enjam we browser',
                'icon' => 'ti-devices',
                'color' => 'emerald',
                'fields' => [
                ['Browser', $log->browser, $browserIcon],
                ['Operasion ulgam', $log->operating_system, $osIcon],
                ['Enjam', $log->device, $deviceIcon],
                ['User-Agent', $log->user_agent, 'ti-code'],
                ],
                ],
                [
                'title' => 'Tor we ýerleşýän ýer',
                'icon' => 'ti-map-pin',
                'color' => 'amber',
                'fields' => [
                ['IP adres', $log->ip_address, 'ti-network'],
                ['Ýurt', $log->country, 'ti-flag'],
                ['Sebit', $log->region, 'ti-map'],
                ['Şäher', $log->city, 'ti-building'],
                ['GPS giňişlik', $log->latitude, 'ti-map-pin'],
                ['GPS uzynlyk', $log->longitude, 'ti-compass'],
                ['Session ID', $log->session_key, 'ti-key'],
                ],
                ],
                [
                'title' => 'Baglanyşykly ýazgy',
                'icon' => 'ti-database',
                'color' => 'rose',
                'fields' => [
                ['Subject type', $log->subject_type, 'ti-layers'],
                ['Subject ID', $log->subject_id, 'ti-fingerprint'],
                ],
                ],
                ];
                $colorClasses = [
                'sky' => 'bg-sky-500/10 text-sky-400',
                'violet' => 'bg-violet-500/10 text-violet-400',
                'emerald' => 'bg-emerald-500/10 text-emerald-400',
                'amber' => 'bg-amber-500/10 text-amber-400',
                'rose' => 'bg-rose-500/10 text-rose-400',
                ];
                @endphp
                <div class="mx-auto max-w-6xl space-y-6 text-slate-100">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <a href="{{ route('admin.activity-logs.index') }}" class="inline-flex items-center gap-2 text-sm text-sky-300 transition hover:text-sky-200">
                                <i class="ti ti-arrow-left text-lg"></i>
                                Activity Logs
                            </a>
                            <h1 class="mt-2 flex items-center gap-2 text-2xl font-extrabold">
                                <i class="ti ti-file-search text-2xl text-sky-400"></i>
                                Hereketiň giňişleýin maglumatlary
                            </h1>
                            <p class="mt-1 flex items-center gap-2 text-sm text-slate-400">
                                <i class="ti ti-hash"></i>
                                #{{ $log->id }}
                                <span>·</span>
                                <i class="ti ti-clock"></i>
                                {{ $log->created_at?->format('Y-m-d H:i:s.u') ?? '—' }}
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/10 px-4 py-2 text-sm">
                            <i class="ti ti-activity text-emerald-400"></i>
                            {{ ucfirst($log->event_source ?? 'Unknown') }}
                        </span>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach($groups as $group)
                        <section class="rounded-3xl border border-white/10 bg-white/6 p-5 shadow-xl backdrop-blur-2xl transition hover:border-white/20">
                            <h2 class="mb-5 flex items-center gap-3 font-bold">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $colorClasses[$group['color']] ?? 'bg-white/10 text-white' }}">
                                    <i class="ti {{ $group['icon'] }} text-xl"></i>
                                </span>
                                {{ $group['title'] }}
                            </h2>
                            <dl class="space-y-3">
                                @foreach($group['fields'] as [$label, $value, $icon])
                                <div class="grid gap-2 border-b border-white/[0.07] pb-3 last:border-0 sm:grid-cols-[150px_1fr]">
                                    <dt class="flex items-center gap-2 text-sm text-slate-400">
                                        <i class="ti {{ $icon }} text-base text-slate-400"></i>
                                        {{ $label }}
                                    </dt>
                                    <dd class="break-all text-sm text-slate-100">
                                        {{ filled($value) ? $value : '—' }}
                                    </dd>
                                </div>
                                @endforeach
                            </dl>
                        </section>
                        @endforeach
                    </div>
                    <section class="rounded-3xl border border-white/10 bg-white/6 p-5 shadow-xl backdrop-blur-2xl">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <h2 class="flex items-center gap-3 font-bold">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-fuchsia-500/10 text-fuchsia-400">
                                    <i class="ti ti-braces text-xl"></i>
                                </span>
                                Goşmaça metadata
                            </h2>
                            <span class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-slate-400">
                                <i class="ti ti-file-code mr-1"></i>
                                JSON
                            </span>
                        </div>
                        <pre class="overflow-x-auto whitespace-pre-wrap wrap-break-word rounded-2xl border border-white/10 bg-slate-950/60 p-4 text-xs leading-6 text-emerald-300">{{ json_encode($log->metadata ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                    </section>
                </div>
                @endsection