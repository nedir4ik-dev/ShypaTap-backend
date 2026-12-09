@extends('layouts.app')
@section('title', 'Hereketleriň taryhy')
@section('content')
<div class="mx-auto max-w-375 space-y-6 text-slate-900 dark:text-slate-100">
    <header class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold">Activity Logs</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Ähli rollaryň frontend we backend hereketleriniň audit taryhy.</p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white/80 px-4 py-2 text-sm shadow-xl backdrop-blur-2xl dark:border-white/10 dark:bg-white/[0.07]"><b>{{ $logs->total() }}</b> ýazgy tapyldy</div>
    </header>
    @if(session('status'))
    <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-3 text-emerald-800 backdrop-blur-xl dark:border-emerald-300/20 dark:bg-emerald-400/10 dark:text-emerald-200">
        {{ session('status') }}
    </div>
    @endif
    <section class="rounded-3xl border border-slate-200/80 bg-white/80 p-4 shadow-2xl shadow-slate-900/5 backdrop-blur-2xl dark:border-white/10 dark:bg-white/6 dark:shadow-black/20">
        <form method="GET" class="grid gap-3 md:grid-cols-5">
            <input name="q" value="{{ request('q') }}" placeholder="Ulanyjy, email, hereket ýa-da IP" class="rounded-2xl border border-slate-300/80 bg-white p-2.5 text-slate-900 placeholder:text-slate-400 focus:border-sky-500 focus:outline-none dark:border-white/10 dark:bg-slate-950/60 dark:text-white dark:placeholder:text-slate-500 dark:focus:border-sky-400/60">
            <select name="role" class="rounded-2xl border border-slate-300/80 bg-white p-2.5 text-slate-900 focus:border-sky-500 focus:outline-none dark:border-white/10 dark:bg-slate-950/60 dark:text-white dark:focus:border-sky-400/60">
                <option value="">Ähli rollar</option>
                @foreach($roles as $role)
                <option value="{{ $role }}"
                    @selected(request('role')===$role)>{{ $role }}
                </option>
                @endforeach
            </select>
            <select name="source" class="rounded-2xl border border-slate-300/80 bg-white p-2.5 text-slate-900 focus:border-sky-500 focus:outline-none dark:border-white/10 dark:bg-slate-950/60 dark:text-white dark:focus:border-sky-400/60">
                <option value="">Frontend + Backend</option>
                <option value="frontend" @selected(request('source')==='frontend' )>Frontend</option>
                <option value="backend" @selected(request('source')==='backend' )>Backend</option>
            </select>
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-2xl border border-slate-300/80 bg-white p-2.5 text-slate-900 focus:border-sky-500 focus:outline-none dark:border-white/10 dark:bg-slate-950/60 dark:text-white dark:focus:border-sky-400/60">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-2xl border border-slate-300/80 bg-white p-2.5 text-slate-900 focus:border-sky-500 focus:outline-none dark:border-white/10 dark:bg-slate-950/60 dark:text-white dark:focus:border-sky-400/60">
            <div class="flex gap-2 md:col-span-5">
                <button type="submit" class="rounded-2xl border border-sky-600/20 bg-sky-600 px-5 py-2 font-semibold text-white shadow-lg shadow-sky-900/20 hover:bg-sky-500 dark:border-sky-300/20 dark:bg-sky-500/80 dark:shadow-sky-900/30 dark:hover:bg-sky-500">Süz</button>
                <a href="{{ route('admin.activity-logs.index') }}" class="rounded-2xl border border-slate-300/80 bg-white/80 px-5 py-2 text-slate-800 hover:bg-slate-100 dark:border-white/10 dark:bg-white/10 dark:text-slate-100 dark:hover:bg-white/15">Arassala</a>
            </div>
        </form>
    </section>
    <section class="rounded-3xl border border-slate-200/80 bg-white/80 p-4 shadow-2xl shadow-slate-900/5 backdrop-blur-2xl dark:border-white/10 dark:bg-white/6 dark:shadow-black/20">
        <h2 class="mb-3 font-bold">Saklama we arassalama sazlamasy</h2>
        <div class="flex flex-wrap items-end justify-between gap-4">
            <form method="POST" action="{{ route('admin.activity-logs.retention') }}" class="flex flex-wrap items-end gap-2">@csrf
                <label class="text-sm text-slate-700 dark:text-slate-300">Ýazgylary näçe wagt saklamaly?<select name="retention_period" class="mt-1 block rounded-2xl border border-slate-300/80 bg-white p-3 text-slate-900 focus:border-sky-500 focus:outline-none dark:border-white/10 dark:bg-slate-950/70 dark:text-white dark:focus:border-sky-400/60">
                        <option value="1_hour" @selected(($settings->retention_period ?? '')==='1_hour')>1 sagat</option>
                        <option value="1_day" @selected(($settings->retention_period ?? '')==='1_day')>1 gün</option>
                        <option value="1_week" @selected(($settings->retention_period ?? '')==='1_week')>1 hepde</option>
                        <option value="1_month" @selected(($settings->retention_period ?? '1_month')==='1_month')>1 aý</option>
                        <option value="all" @selected(($settings->retention_period ?? '')==='all')>Hemişelik</option>
                    </select></label>
                <button type="submit" class="rounded-2xl border border-slate-300/80 bg-slate-900/5 px-4 py-2 font-semibold text-slate-900 hover:bg-slate-900/10 dark:border-white/10 dark:bg-white/15 dark:text-white dark:hover:bg-white/20">Sazlamany sakla</button>
            </form>
            <div class="flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.activity-logs.purge') }}" onsubmit="return confirm('Saklama möhletinden köne ýazgylary pozmalymy?')">@csrf @method('DELETE')<input type="hidden" name="scope" value="expired"><button type="submit" class="rounded-2xl border border-amber-600/20 bg-amber-500 px-4 py-2 font-semibold text-white hover:bg-amber-600 dark:border-amber-300/20 dark:bg-amber-500/80 dark:hover:bg-amber-500">Köne ýazgylary poz</button></form>
                <form method="POST" action="{{ route('admin.activity-logs.purge') }}" onsubmit="return confirm('Ähli Activity Log ýazgylary doly pozular. Bu amal yzyna gaýtarylmaýar. Dowam etmelimi?')">@csrf @method('DELETE')<input type="hidden" name="scope" value="all"><button type="submit" class="rounded-2xl border border-rose-700/20 bg-rose-600 px-4 py-2 font-semibold text-white hover:bg-rose-700 dark:border-rose-300/20 dark:bg-rose-600/90 dark:hover:bg-rose-600">Ählisini poz</button></form>
            </div>
        </div>
        <p class="mt-3 text-xs text-slate-600 dark:text-slate-400">Awtomatiki arassalama scheduler işleýän serwerde ýerine ýetirilýär. “Hemişelik” saýlansa awtomatiki pozma bolmaz.</p>
    </section>
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/80 shadow-2xl shadow-slate-900/5 backdrop-blur-2xl dark:border-white/10 dark:bg-white/5.5 dark:shadow-black/20">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-900/5 text-xs uppercase tracking-wide text-slate-600 dark:bg-white/8 dark:text-slate-400">
                    <tr>@foreach(['Wagt','Ulanyjy / rol','Hereket','Çeşme','Sahypa','Netije',''] as $heading)<th class="whitespace-nowrap p-4">{{ $heading }}</th>@endforeach</tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr class="border-t border-slate-200/70 transition hover:bg-slate-900/3 dark:border-white/[0.07] dark:hover:bg-white/4.5">
                        <td class="whitespace-nowrap p-4 text-slate-700 dark:text-slate-300">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        <td class="p-4"><b>{{ $log->user_name ?? 'Ulgam / Myhman' }}</b>
                            <div class="text-xs text-slate-600 dark:text-slate-400">{{ $log->user_email }}</div><span class="text-xs text-slate-500">{{ $log->user_role }}</span>
                        </td>
                        <td class="max-w-xs p-4">
                            <div class="truncate font-semibold" title="{{ $log->event }}">{{ $log->event }}</div>
                            <div class="text-xs text-slate-500">{{ $log->method }}</div>
                        </td>
                        <td class="p-4"><span class="rounded-full border border-slate-300/80 bg-slate-900/5 px-2.5 py-1 text-xs text-slate-800 dark:border-white/10 dark:bg-white/10 dark:text-slate-100">{{ $log->event_source ? ucfirst($log->event_source) : '—' }}</span></td>
                        <td class="max-w-55 p-4">
                            <div class="truncate text-xs text-slate-700 dark:text-slate-300" title="{{ $log->page_url }}">{{ $log->route_name ?: (parse_url($log->page_url ?? '', PHP_URL_PATH) ?: '—') }}</div>
                        </td>
                        <td class="whitespace-nowrap p-4">
                            @php
                            $status = (int) $log->status_code;

                            $statusClass = match (true) {
                            $status >= 200 && $status < 300=> 'border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-300',
                                $status >= 300 && $status < 400=> 'border-sky-500/30 bg-sky-500/10 text-sky-700 dark:bg-sky-400/10 dark:text-sky-300',
                                    $status >= 400 && $status < 500=> 'border-amber-500/30 bg-amber-500/10 text-amber-700 dark:bg-amber-400/10 dark:text-amber-300',
                                        $status >= 500 && $status < 600=> 'border-rose-500/30 bg-rose-500/10 text-rose-700 dark:bg-rose-400/10 dark:text-rose-300',
                                            default => 'border-slate-300/80 bg-slate-900/5 text-slate-600 dark:border-white/10 dark:bg-white/10 dark:text-slate-300',
                                            };
                                            @endphp

                                            <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">
                                                {{ $log->status_code ?? '—' }}
                                            </span>

                                            <div class="mt-0.5 text-xs text-slate-500">
                                                {{ $log->duration_ms !== null ? $log->duration_ms.' ms' : '' }}
                                            </div>
                        </td>
                        <td class="whitespace-nowrap p-4">
                            <a href="{{ route('admin.activity-logs.show', $log) }}"
                                title="Jikme-jiklikleri gör"
                                class="group inline-flex items-center justify-center rounded-lg border border-sky-600/20 bg-sky-500/10 p-2 text-sky-700 transition-all duration-300 hover:bg-sky-500 hover:text-white dark:text-sky-200">

                                <i class="ti ti-eye text-lg transition-all duration-300 group-hover:scale-0"></i>
                                <i class="ti ti-eye-check absolute text-lg scale-0 transition-all duration-300 group-hover:scale-100"></i>
                            </a>
                        </td>
                    </tr>
                    @empty<tr>
                        <td colspan="7" class="p-10 text-center text-slate-600 dark:text-slate-400">Entäk hereket ýazgysy ýok.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200/70 p-4 dark:border-white/10">{{ $logs->links() }}</div>
    </section>
</div>
@endsection