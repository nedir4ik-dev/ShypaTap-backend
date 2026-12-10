@extends('layouts.app')
@section('title','Patient AI dolandyryşy')
@section('header','Patient AI dolandyryşy')
@section('content')
<div class="relative mx-auto max-w-6xl space-y-6 overflow-hidden py-6">
    @if(session('success'))
    <div class="relative rounded-2xl border border-emerald-300/40 bg-emerald-100/60 p-4 text-emerald-900 shadow-lg shadow-emerald-500/5 backdrop-blur-sm dark:border-emerald-400/20 dark:bg-emerald-900/30 dark:text-emerald-200">
        <div class="flex items-center gap-3"><span class="text-xl">✓</span><span>{{ session('success') }}</span></div>
    </div>
    @endif
    @if($errors->any())
    <div class="relative rounded-2xl border border-red-300/40 bg-red-100/60 p-4 text-red-900 shadow-lg backdrop-blur-sm dark:border-red-400/20 dark:bg-red-900/30 dark:text-red-200">
        <div class="flex items-center gap-3"><span class="text-xl">!</span><span>{{ $errors->first() }}</span></div>
    </div>
    @endif
    <div class="relative grid gap-4 md:grid-cols-3">
        <div class="glass-spotlight group rounded-3xl border border-white/60 bg-white/50 p-6 shadow-xl shadow-slate-900/5 backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:bg-white/70 dark:border-white/10 dark:bg-slate-900/50 dark:hover:bg-slate-800/70">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Şu günki AI soraglary</span>
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-500/10 text-xl text-emerald-600 dark:text-emerald-400">✦</span>
            </div>
            <div class="text-4xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $usage }}</div>
            <p class="mt-2 text-xs text-slate-500">Şu gün ulanylan AI soraglary</p>
        </div>
        <div class="glass-spotlight group rounded-3xl border border-white/60 bg-white/50 p-6 shadow-xl shadow-slate-900/5 backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:bg-white/70 dark:border-white/10 dark:bg-slate-900/50 dark:hover:bg-slate-800/70">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Soňky ýalňyşlyklar</span>
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-rose-500/10 text-xl text-rose-500">⚠</span>
            </div>
            <div class="text-4xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $aiErrors->count() }}</div>
            <p class="mt-2 text-xs text-slate-500">Hasaba alnan ýalňyşlyklar</p>
        </div>
        <div class="glass-spotlight group rounded-3xl border border-white/60 bg-white/50 p-6 shadow-xl shadow-slate-900/5 backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:bg-white/70 dark:border-white/10 dark:bg-slate-900/50 dark:hover:bg-slate-800/70">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">AI Model</span>
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-cyan-500/10 text-xl text-cyan-600 dark:text-cyan-400">◈</span>
            </div>
            <div class="break-all text-sm font-bold leading-relaxed text-slate-900 dark:text-white">{{ $settings['ai_model'] ?? 'meta-llama/llama-3.3-70b-instruct:free' }}</div>
            <p class="mt-2 text-xs text-slate-500">Häzirki ulanylýan model</p>
        </div>
    </div>
    <section class="glass-spotlight relative overflow-hidden rounded-3xl border border-white/60 bg-white/50 p-6 shadow-2xl shadow-slate-900/5 backdrop-blur-sm md:p-8 dark:border-white/10 dark:bg-slate-900/50">
        <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="mb-1 text-xs font-bold uppercase tracking-[0.2em] text-emerald-600 dark:text-emerald-400">Configuration</div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">AI sazlamalary</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Emeli aň hyzmatynyň sazlamalaryny dolandyryň.</p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 text-gray-600 dark:text-gray-400">
                <i class="ti ti-settings text-2xl"></i>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.ai.update') }}" class="space-y-5">
            @csrf
            @method('PUT')
            <label class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border border-white/70 bg-white/40 p-4 transition hover:bg-white/70 dark:border-white/10 dark:bg-white/5 dark:hover:bg-white/10">
                <div>
                    <div class="font-semibold text-slate-800 dark:text-white">AI hyzmatyny işlet</div>
                    <p class="mt-1 text-xs text-slate-500">AI hyzmatyny işjeň ýa-da hereketsiz ediň.</p>
                </div>
                <span class="relative inline-flex items-center">
                    <input type="hidden" name="ai_enabled" value="0">
                    <input type="checkbox" name="ai_enabled" value="1" @checked(($settings['ai_enabled'] ?? '1' )==='1' ) class="peer sr-only">
                    <span class="h-7 w-12 rounded-full bg-slate-300 transition peer-checked:bg-emerald-500 dark:bg-slate-700"></span>
                    <span class="absolute left-1 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                </span>
            </label>
            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200">
                Umumy günlük limit
                <div class="ai-rotating mt-2">
                    <input class="bg-white/50 p-3.5 font-medium text-slate-900 placeholder:text-slate-400 dark:bg-slate-950/40 dark:text-white"
                        type="number" min="1" max="1000"
                        name="ai_daily_limit"
                        value="{{ $settings['ai_daily_limit'] ?? 10 }}" required>
                </div>
            </label>
            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200">
                OpenRouter mugt modeli
                <div class="ai-rotating mt-2">
                    <select class="bg-white/50 p-3.5 text-slate-900 dark:bg-slate-950 dark:text-white"
                        name="ai_model" required>
                        <option value="{{ $settings['ai_model'] ?? 'meta-llama/llama-3.3-70b-instruct:free' }}">
                            Häzirki: {{ $settings['ai_model'] ?? 'meta-llama/llama-3.3-70b-instruct:free' }}
                        </option>
                        @foreach($models as $model)
                        <option value="{{ $model['id'] }}" @selected(($settings['ai_model'] ?? '' )===$model['id'])>
                            {{ $model['name'] }} — {{ $model['id'] }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <span class="mt-2 block text-xs font-normal text-slate-500">OpenRouter-den elýeterli mugt modeller çekilýär. Sanaw ýüklenmese häzirki model ID-si saklanýar.</span>
            </label>
            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200">
                AI system prompt (islege görä)
                <div class="ai-rotating mt-2">
                    <textarea class="bg-white/50 p-4 text-slate-900 dark:bg-slate-950/40 dark:text-white"
                        rows="4" name="system_prompt"
                        placeholder="AI üçin system prompt...">{{ $settings['system_prompt'] ?? '' }}</textarea>
                </div>
            </label>
            <div class="flex flex-wrap items-center gap-3 border-t border-white/40 pt-5 dark:border-white/10">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-6 py-3 text-sm font-semibold text-emerald-700 shadow-sm backdrop-blur-sm transition-all duration-200 hover:border-emerald-500/40 hover:bg-emerald-500/20 active:scale-[0.98] dark:border-emerald-400/20 dark:bg-emerald-400/10 dark:text-emerald-300 dark:hover:bg-emerald-400/20">
                    <i class="ti ti-device-floppy text-lg"></i>
                    Sazlamalary sakla
                </button>
            </div>
        </form>
        <form method="POST" action="{{ route('admin.ai.test') }}" class="mt-3">
            @csrf
            <button class="rounded-2xl border border-white/70 bg-white/50 px-6 py-3 font-semibold text-slate-700 shadow-sm transition hover:bg-white/80 dark:border-white/10 dark:bg-white/5 dark:text-slate-200 dark:hover:bg-white/10">↗ Test Model</button>
        </form>
    </section>
    <section class="glass-spotlight relative overflow-hidden rounded-3xl border border-white/60 bg-white/50 p-6 shadow-2xl shadow-slate-900/5 backdrop-blur-sm md:p-8 dark:border-white/10 dark:bg-slate-900/50">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="mb-1 text-xs font-bold uppercase tracking-[0.2em] text-cyan-600 dark:text-cyan-400">User Management</div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Ulanyjy limitleri</h2>
                <p class="mt-1 text-sm text-slate-500">Her ulanyjy üçin aýratyn günlük AI limitini belläň.</p>
            </div>
            <span class="rounded-xl border border-cyan-400/20 bg-cyan-500/10 px-3 py-2 text-sm font-semibold text-cyan-700 dark:text-cyan-300">{{ $users->count() }} ulanyjy</span>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-white/60 dark:border-white/10">
            <table class="w-full min-w-162.5 text-left text-sm">
                <thead class="bg-slate-100/60 text-xs uppercase tracking-wider text-slate-500 dark:bg-white/5 dark:text-slate-400">
                    <tr>
                        <th class="p-4">Ulanyjy</th>
                        <th class="p-4">Şu gün ulanylan</th>
                        <th class="p-4">Aýratyn limit</th>
                        <th class="p-4">Hereket</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60 dark:divide-white/10">
                    @foreach($users as $u)
                    <tr class="transition hover:bg-white/50 dark:hover:bg-white/5">
                        <td class="p-4">
                            <div class="font-semibold text-slate-800 dark:text-white">{{ $u->name }}</div>
                            <div class="mt-1 text-xs text-slate-500">{{ $u->email }}</div>
                        </td>
                        <td class="p-4"><span class="rounded-lg bg-emerald-500/10 px-3 py-1.5 font-bold text-emerald-700 dark:text-emerald-400">{{ $u->used }}</span></td>
                        <td class="p-4 font-medium text-slate-600 dark:text-slate-300">{{ $u->daily_limit ?? 'Umumy limit' }}</td>
                        <td class="p-4">
                            <form method="POST" action="{{ route('admin.ai.user-limit',$u) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <div class="ai-rotating">
                                    <input
                                        class="w-full rounded-2xl bg-white/50 p-3.5 text-slate-900 outline-none dark:bg-slate-950/40 dark:text-white"
                                        type="number"
                                        name="ai_daily_limit"
                                        value="{{ $settings['ai_daily_limit'] ?? 10 }}"
                                        min="1"
                                        max="1000"
                                        required>
                                </div>
                                <button class="rounded-xl bg-slate-800 px-4 py-2.5 font-semibold text-white transition hover:bg-emerald-600 dark:bg-slate-700 dark:hover:bg-emerald-600">Sakla</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-4 flex items-center gap-2 text-xs text-slate-500"><span class="text-base">ⓘ</span> Aýratyn limiti aýyrmak üçin formany boş goýup saklaň.</p>
    </section>
    <section class="glass-spotlight relative overflow-hidden rounded-3xl border border-white/60 bg-white/50 p-6 shadow-2xl shadow-slate-900/5 backdrop-blur-sm md:p-8 dark:border-white/10 dark:bg-slate-900/50">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="mb-1 text-xs font-bold uppercase tracking-[0.2em] text-rose-500">System Monitoring</div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">AI ýalňyşlyklary</h2>
                <p class="mt-1 text-sm text-slate-500">AI ulgamynda ýüze çykan soňky ýalňyşlyklar.</p>
            </div>
            <span class="rounded-xl border border-rose-400/20 bg-rose-500/10 px-3 py-2 text-sm font-bold text-rose-600 dark:text-rose-400">{{ $aiErrors->count() }} ýalňyşlyk</span>
        </div>
        <div class="space-y-3">
            @forelse($aiErrors as $e)
            <div class="rounded-2xl border border-white/70 bg-white/40 p-4 transition hover:bg-white/70 dark:border-white/10 dark:bg-white/5 dark:hover:bg-white/10">
                <div class="flex flex-wrap justify-between gap-2">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ $e->created_at }} · {{ $e->user?->name ?? 'Ulanyjy ýok' }}</span>
                    <span class="rounded-lg bg-slate-500/10 px-2 py-1 text-xs font-semibold text-slate-600 dark:text-slate-300">{{ $e->model }} · HTTP {{ $e->http_status ?? '—' }}</span>
                </div>
                <p class="mt-3 font-bold text-rose-600 dark:text-rose-400">{{ $e->error_type }}</p>
                <p class="mt-2 wrap-break-word text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $e->message }}</p>
            </div>
            @empty
            <div class="rounded-2xl border border-dashed border-emerald-400/30 bg-emerald-500/5 px-4 py-10 text-center">
                <div class="mb-3 text-4xl text-emerald-500">✓</div>
                <p class="font-semibold text-slate-700 dark:text-slate-200">Entäk ýalňyşlyk ýok.</p>
                <p class="mt-1 text-xs text-slate-500">AI ulgamy boýunça hasaba alnan ýalňyşlyk ýok.</p>
            </div>
            @endforelse
        </div>
    </section>
</div>

<style>
    .glass-spotlight {
        position: relative;
        overflow: hidden;
    }

    .glass-spotlight::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.3s ease;
        background: radial-gradient(350px circle at var(--mouse-x, -200px) var(--mouse-y, -200px),
                rgba(255, 255, 255, 0.55),
                transparent 70%);
        z-index: 1;
    }

    .dark .glass-spotlight::after {
        background: radial-gradient(350px circle at var(--mouse-x, -200px) var(--mouse-y, -200px),
                rgba(255, 255, 255, 0.08),
                transparent 70%);
    }

    .glass-spotlight:hover::after {
        opacity: 1;
    }

    .glass-spotlight>* {
        position: relative;
        z-index: 2;
    }

    @property --orbit-angle {
        syntax: "<angle>";
        initial-value: 0deg;
        inherits: false;
    }

    .ai-rotating {
        position: relative;
        isolation: isolate;
        border-radius: 16px;
        padding: 1.5px;
        z-index: 0;
        width: 100%;
        box-sizing: border-box;
        border: 1px solid rgba(15, 23, 42, 0.15);
    }

    .dark .ai-rotating {
        border-color: rgba(255, 255, 255, 0.15);
    }

    .ai-rotating::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        padding: 1.5px;

        background: conic-gradient(from var(--orbit-angle),
                transparent 0deg,
                transparent 260deg,
                rgba(15, 23, 42, .15) 290deg,
                #0f172a 320deg,
                #475569 340deg,
                transparent 360deg);

        opacity: 0;
        pointer-events: none;
        z-index: 2;

        -webkit-mask: linear-gradient(#fff 0 0) content-box,
            linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
    }

    .ai-rotating:focus-within::before {
        opacity: 1;
        animation: orbit-white 2.5s linear infinite;
    }

    .dark .ai-rotating::before {
        background: conic-gradient(from var(--orbit-angle),
                transparent 0deg,
                transparent 260deg,
                rgba(255, 255, 255, .2) 290deg,
                #fff 320deg,
                rgba(255, 255, 255, .7) 340deg,
                transparent 360deg);
    }

    .ai-rotating>input,
    .ai-rotating>select,
    .ai-rotating>textarea {
        display: block;
        width: 100%;
        box-sizing: border-box;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        border-radius: 14px;
        position: relative;
        z-index: 1;
    }

    @keyframes orbit-white {
        to {
            --orbit-angle: 360deg;
        }
    }
</style>

<script>
    document.querySelectorAll('.glass-spotlight').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
            card.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
        });
    });
</script>
@endsection