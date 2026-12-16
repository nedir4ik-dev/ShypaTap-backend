<?php
$user = auth()->user();
$initial = mb_strtoupper(mb_substr($user?->name ?? 'A', 0, 1));

$currentLocale = app()->getLocale();
$locales = [
'tk' => ['label' => 'Türkmençe', 'short' => 'TM'],
'ru' => ['label' => 'Русский', 'short' => 'RU'],
'en' => ['label' => 'English', 'short' => 'EN'],
];
$activeLocale = $locales[$currentLocale] ?? $locales['tk'];
?>

<header class="flex min-h-16 w-full items-center justify-between gap-4 rounded-4xl border border-slate-200/80 bg-white/30 px-4 py-2.5 shadow-sm backdrop-blur-sm dark:border-slate-300/30 dark:bg-slate-900/30 sm:px-5">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button" onclick="toggleSidebar()" aria-label="Menýuny aç"
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-3xl border border-slate-200 text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 md:hidden">
            <i class="ti ti-menu-2 text-xl leading-none"></i>
        </button>
        <div class="truncate text-base font-bold text-slate-900 dark:text-white sm:text-lg">
            <?php echo $__env->yieldContent('header', 'Dolandyryş paneli'); ?>
        </div>
    </div>

    <div class="flex shrink-0 items-center gap-2 sm:gap-3">
        <div class="relative" id="locale-dropdown-wrapper">
            <button type="button" id="locale-dropdown-btn" aria-haspopup="listbox" aria-expanded="false" aria-label="Dil saýla" onclick="toggleLocaleDropdown(event)" class="group flex h-9 items-center gap-1.5 rounded-full border border-slate-200 bg-white/70 px-3 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-slate-300 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 dark:border-slate-700 dark:bg-slate-900/70 dark:text-slate-200 dark:hover:border-slate-600 dark:hover:bg-slate-800">
                <i class="ti ti-world text-base leading-none text-slate-500 transition group-hover:text-blue-600 dark:text-slate-400 dark:group-hover:text-blue-400"></i>
                <span><?php echo e($activeLocale['short']); ?></span>
                <i id="locale-chevron" class="ti ti-chevron-down text-sm leading-none text-slate-400 transition-transform duration-200"></i>
            </button>

            <div id="locale-dropdown-menu" role="listbox" aria-label="Diller" class="pointer-events-none absolute right-0 z-50 mt-2 w-40 origin-top-right scale-95 rounded-2xl border border-slate-200/90 bg-white/70 p-1.5 opacity-0 shadow-lg backdrop-blur-sm transition-all duration-150 dark:border-slate-700/90 dark:bg-slate-900/70">
                <?php $__currentLoopData = $locales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $isSelected = $currentLocale === $code; ?>
                <a
                    href="<?php echo e(url('/locale/' . $code)); ?>"
                    role="option"
                    aria-selected="<?php echo e($isSelected ? 'true' : 'false'); ?>"
                    class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition <?php echo e($isSelected
                            ? 'bg-blue-50 text-blue-700 dark:bg-blue-500/20 dark:text-blue-300'
                            : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'); ?>">
                    <span class="flex items-center gap-2">
                        <span class="inline-flex h-5 w-6 items-center justify-center rounded-md bg-slate-100 text-[10px] font-bold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <?php echo e($item['short']); ?>

                        </span>
                        <span><?php echo e($item['label']); ?></span>
                    </span>

                    <?php if($isSelected): ?>
                    <i class="ti ti-check text-sm leading-none text-blue-600 dark:text-blue-400"></i>
                    <?php endif; ?>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <button type="button" onclick="toggleDarkMode()" title="Režimi üýtget" aria-label="Režimi üýtget"
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-slate-200 text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
            <i id="theme-icon" class="ti ti-moon text-xl leading-none"></i>
        </button>

        <a href="<?php echo e(route('admin.profile.edit')); ?>"
            class="hidden max-w-48 items-center gap-2 rounded-4xl border border-slate-200 px-1.5 py-1.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-100 dark:hover:bg-slate-800 sm:flex">
            <?php if($user?->avatar_url): ?>
            <img src="<?php echo e($user->avatar_url); ?>" alt="Profil" class="h-8 w-8 shrink-0 rounded-full object-cover">
            <?php else: ?>
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold leading-none text-blue-700 dark:bg-blue-500/45 dark:text-blue-300">
                <?php echo e($initial); ?>

            </span>
            <?php endif; ?>
            <span class="truncate"><?php echo e($user?->name ?? 'Admin'); ?></span>
        </a>
    </div>
</header>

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
</script><?php /**PATH /Users/macbookair/Desktop/ShypaTap-backend/resources/views/layouts/partials/navbar.blade.php ENDPATH**/ ?>