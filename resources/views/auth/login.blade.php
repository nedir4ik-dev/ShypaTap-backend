<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ŞypaTap - Ulgama Giriş</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="flex h-full items-center justify-center bg-gray-50 p-4 transition-colors duration-200 dark:bg-gray-900">

    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-xl transition-colors dark:border-gray-700 dark:bg-gray-800">

        @php
        $currentLocale = app()->getLocale();
        $locales = [
        'tk' => ['label' => 'Türkmençe', 'short' => 'TM'],
        'ru' => ['label' => 'Русский', 'short' => 'RU'],
        'en' => ['label' => 'English', 'short' => 'EN'],
        ];
        $activeLocale = $locales[$currentLocale] ?? $locales['tk'];
        @endphp

        <div class="mb-4 flex justify-end">
            <div class="relative" id="locale-dropdown-wrapper">
                <button type="button" id="locale-dropdown-btn" aria-haspopup="listbox" aria-expanded="false" aria-label="Dil saýla" onclick="toggleLocaleDropdown(event)" class="group flex h-9 items-center gap-1.5 rounded-full border border-slate-200 bg-white/80 px-3 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-slate-300 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 dark:border-slate-700 dark:bg-slate-900/80 dark:text-slate-200 dark:hover:border-slate-600 dark:hover:bg-slate-900">
                    <i class="ti ti-world text-base leading-none text-slate-500 transition group-hover:text-blue-600 dark:text-slate-400 dark:group-hover:text-blue-400"></i>
                    <span>{{ $activeLocale['short'] }}</span>
                    <i id="locale-chevron" class="ti ti-chevron-down text-sm leading-none text-slate-400 transition-transform duration-200"></i>
                </button>

                <div id="locale-dropdown-menu" role="listbox" aria-label="Diller" class="pointer-events-none absolute right-0 z-50 mt-2 w-40 origin-top-right scale-95 rounded-2xl border border-slate-200/90 bg-white/95 p-1.5 opacity-0 shadow-lg backdrop-blur-sm transition-all duration-150 dark:border-slate-700/90 dark:bg-slate-900/95">
                    @foreach ($locales as $code => $item)
                    @php $isSelected = $currentLocale === $code; @endphp
                    <a
                        href="{{ url('/locale/' . $code) }}"
                        role="option"
                        aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                        class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition {{ $isSelected
                                ? 'bg-blue-50 text-blue-700 dark:bg-blue-500/20 dark:text-blue-300'
                                : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                        <span class="flex items-center gap-2">
                            <span class="inline-flex h-5 w-6 items-center justify-center rounded-md bg-slate-100 text-[10px] font-bold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                {{ $item['short'] }}
                            </span>
                            <span>{{ $item['label'] }}</span>
                        </span>

                        @if ($isSelected)
                        <i class="ti ti-check text-sm leading-none text-blue-600 dark:text-blue-400"></i>
                        @endif
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mb-8 text-center">
            <h1 class="mb-2 text-3xl font-extrabold text-blue-600 dark:text-blue-400">ŞypaTap</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Ulgama girmek üçin maglumatlaryňyzy giriziň</p>
        </div>

        @if ($errors->any())
        <div class="mb-6 flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
            <i class="ti ti-alert-circle shrink-0 text-lg"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300">Email Salgyňyz</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <i class="ti ti-mail text-lg"></i>
                    </span>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full rounded-xl border border-gray-300 bg-gray-50 py-2.5 pl-10 pr-4 text-sm text-gray-900 placeholder-gray-400 transition focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                        placeholder="admin@example.com">
                </div>
            </div>

            <div>
                <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300">Parolyňyz</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <i class="ti ti-lock text-lg"></i>
                    </span>
                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full rounded-xl border border-gray-300 bg-gray-50 py-2.5 pl-10 pr-4 text-sm text-gray-900 placeholder-gray-400 transition focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                        placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white shadow-lg shadow-blue-500/25 transition duration-200 hover:bg-blue-700">
                <i class="ti ti-login text-xl"></i>
                Giriş Et
            </button>
        </form>
    </div>

    <script>
        function closeLocaleDropdown() {
            const btn = document.getElementById('locale-dropdown-btn');
            const menu = document.getElementById('locale-dropdown-menu');
            const chevron = document.getElementById('locale-chevron');
            if (!btn || !menu) return;

            btn.setAttribute('aria-expanded', 'false');
            menu.classList.add('pointer-events-none', 'opacity-0', 'scale-95');
            menu.classList.remove('pointer-events-auto', 'opacity-100', 'scale-100');
            if (chevron) chevron.classList.remove('rotate-180');
        }

        function toggleLocaleDropdown(event) {
            event.stopPropagation();
            const btn = document.getElementById('locale-dropdown-btn');
            const menu = document.getElementById('locale-dropdown-menu');
            const chevron = document.getElementById('locale-chevron');
            if (!btn || !menu) return;

            const isOpen = btn.getAttribute('aria-expanded') === 'true';
            if (isOpen) {
                closeLocaleDropdown();
            } else {
                btn.setAttribute('aria-expanded', 'true');
                menu.classList.remove('pointer-events-none', 'opacity-0', 'scale-95');
                menu.classList.add('pointer-events-auto', 'opacity-100', 'scale-100');
                if (chevron) chevron.classList.add('rotate-180');
            }
        }

        document.addEventListener('click', function(event) {
            const wrapper = document.getElementById('locale-dropdown-wrapper');
            if (wrapper && !wrapper.contains(event.target)) {
                closeLocaleDropdown();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLocaleDropdown();
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            const storedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.classList.toggle('dark', storedTheme === 'dark');
            updateThemeIcon(storedTheme);
        });

        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            const newTheme = isDark ? 'dark' : 'light';
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        }

        function updateThemeIcon(theme) {
            const icon = document.getElementById('theme-icon');
            if (icon) icon.className = theme === 'dark' ?
                'ti ti-sun text-xl text-amber-400' :
                'ti ti-moon text-xl';
        }

        window.toggleSidebar = function() {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (sidebar) sidebar.classList.toggle('-translate-x-full');
            if (backdrop) backdrop.classList.toggle('hidden');
        };
    </script>
    @stack('scripts')
</body>

</html>