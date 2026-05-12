<?php
$currentUser = Auth::user();
$currentLang = $_SESSION['lang'] ?? 'en';
$basePath    = rtrim(BASE_URL, '/');
?>
<nav class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50">
    <div class="container mx-auto px-4 max-w-7xl">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <a href="<?= $basePath ?>/dashboard"
               class="text-xl font-bold text-indigo-600 dark:text-indigo-400 flex-shrink-0 hover:opacity-80 transition-opacity">
                <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="<?= $basePath ?>/dashboard"
                   data-nav-path="<?= $basePath ?>/dashboard"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors">
                    <?= __('nav.dashboard') ?>
                </a>
                <a href="<?= $basePath ?>/tasks"
                   data-nav-path="<?= $basePath ?>/tasks"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors">
                    <?= __('nav.tasks') ?>
                </a>
                <?php if (Auth::role() === 'admin'): ?>
                <a href="<?= $basePath ?>/users"
                   data-nav-path="<?= $basePath ?>/users"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors">
                    <?= __('nav.users') ?>
                </a>
                <?php endif; ?>
                <a href="<?= $basePath ?>/profile"
                   data-nav-path="<?= $basePath ?>/profile"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors">
                    <?= __('nav.profile') ?>
                </a>
            </div>

            <!-- Right side controls -->
            <div class="hidden md:flex items-center space-x-3">

                <!-- Language Switcher -->
                <div class="flex items-center space-x-1 bg-gray-100 dark:bg-gray-700 rounded-lg px-1 py-1">
                    <a href="<?= $basePath ?>/lang/en"
                       class="px-2.5 py-1 rounded-md text-xs font-semibold transition-colors
                              <?= $currentLang === 'en'
                                  ? 'bg-white dark:bg-gray-600 text-indigo-600 dark:text-indigo-400 shadow-sm'
                                  : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?>">
                        EN
                    </a>
                    <a href="<?= $basePath ?>/lang/ms"
                       class="px-2.5 py-1 rounded-md text-xs font-semibold transition-colors
                              <?= $currentLang === 'ms'
                                  ? 'bg-white dark:bg-gray-600 text-indigo-600 dark:text-indigo-400 shadow-sm'
                                  : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?>">
                        BM
                    </a>
                </div>

                <!-- Dark Mode Toggle -->
                <button data-dark-toggle
                        aria-label="Toggle dark mode"
                        class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <!-- Sun icon (shown in dark mode) -->
                    <svg class="icon-sun w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M18.364 18.364l-.707-.707M6.343 6.343l-.707-.707M12 5a7 7 0 100 14A7 7 0 0012 5z"/>
                    </svg>
                    <!-- Moon icon (shown in light mode) -->
                    <svg class="icon-moon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                <!-- User Dropdown -->
                <div class="relative">
                    <button id="userMenuBtn"
                            aria-haspopup="true"
                            aria-expanded="false"
                            class="flex items-center space-x-2 px-3 py-2 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                            <?= strtoupper(mb_substr($currentUser['name'], 0, 1)) ?>
                        </div>
                        <span class="text-sm font-medium max-w-[120px] truncate">
                            <?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="userMenu"
                         class="hidden absolute right-0 mt-2 w-52 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">
                                <?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate">
                                <?= htmlspecialchars($currentUser['email'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <span class="inline-flex mt-1 items-center px-2 py-0.5 rounded-full text-xs font-medium capitalize
                                <?= match($currentUser['role']) {
                                    'admin'  => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
                                    'team'   => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                                    default  => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                } ?>">
                                <?= __('auth.role_' . $currentUser['role']) ?>
                            </span>
                        </div>
                        <a href="<?= $basePath ?>/profile"
                           class="flex items-center px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <?= __('nav.profile') ?>
                        </a>
                        <a href="<?= $basePath ?>/logout"
                           class="flex items-center px-4 py-2.5 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-gray-700 transition-colors border-t border-gray-100 dark:border-gray-700">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <?= __('auth.logout') ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mobile Hamburger -->
            <button id="mobileMenuBtn"
                    aria-label="<?= __('nav.toggle_menu') ?>"
                    aria-expanded="false"
                    class="md:hidden p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-gray-200 dark:border-gray-700 py-3 space-y-1">
            <a href="<?= $basePath ?>/dashboard"
               class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <?= __('nav.dashboard') ?>
            </a>
            <a href="<?= $basePath ?>/tasks"
               class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <?= __('nav.tasks') ?>
            </a>
            <?php if (Auth::role() === 'admin'): ?>
            <a href="<?= $basePath ?>/users"
               class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <?= __('nav.users') ?>
            </a>
            <?php endif; ?>
            <a href="<?= $basePath ?>/profile"
               class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <?= __('nav.profile') ?>
            </a>
            <div class="flex items-center space-x-3 px-3 py-2">
                <a href="<?= $basePath ?>/lang/en"
                   class="text-sm font-medium <?= $currentLang === 'en' ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-500 dark:text-gray-400' ?>">EN</a>
                <span class="text-gray-300 dark:text-gray-600">|</span>
                <a href="<?= $basePath ?>/lang/ms"
                   class="text-sm font-medium <?= $currentLang === 'ms' ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-500 dark:text-gray-400' ?>">BM</a>
                <button data-dark-toggle aria-label="Toggle dark mode"
                        class="ml-auto p-1.5 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="icon-sun w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M18.364 18.364l-.707-.707M6.343 6.343l-.707-.707M12 5a7 7 0 100 14A7 7 0 0012 5z"/>
                    </svg>
                    <svg class="icon-moon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
            </div>
            <div class="pt-2 border-t border-gray-200 dark:border-gray-700">
                <div class="px-3 py-2">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">
                        <?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        <?= htmlspecialchars($currentUser['email'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
                <a href="<?= $basePath ?>/logout"
                   class="flex items-center px-3 py-2 rounded-lg text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-gray-700 transition-colors">
                    <?= __('auth.logout') ?>
                </a>
            </div>
        </div>
    </div>
</nav>
