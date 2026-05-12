<?php
$basePath    = rtrim(BASE_URL, '/');
$currentLang = $_SESSION['lang'] ?? 'en';
$userData    = $userData ?? [];
?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">
        <?= __('profile.title') ?>
    </h1>
    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
        <?= __('profile.member_since') ?>:
        <?= isset($userData['created_at']) ? date('d M Y', strtotime($userData['created_at'])) : '—' ?>
    </p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Left column: Update Profile + Change Password -->
    <div class="lg:col-span-2 space-y-6">

        <!-- ---- Update Profile ---- -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">
                    <?= __('profile.update_profile') ?>
                </h2>
            </div>
            <form method="POST" action="<?= $basePath ?>/profile" class="px-6 py-5 space-y-4">
                <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

                <!-- Full Name -->
                <div>
                    <label for="full_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __('auth.full_name') ?>
                    </label>
                    <input type="text"
                           id="full_name"
                           name="full_name"
                           value="<?= htmlspecialchars($userData['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           required
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600
                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                  focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                  outline-none transition-shadow text-sm">
                </div>

                <!-- Email (read-only) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __('auth.email') ?>
                    </label>
                    <input type="email"
                           value="<?= htmlspecialchars($userData['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           disabled
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700
                                  bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400
                                  cursor-not-allowed text-sm">
                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Email cannot be changed.</p>
                </div>

                <!-- WhatsApp -->
                <div>
                    <label for="whatsapp" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __('auth.whatsapp') ?>
                    </label>
                    <input type="tel"
                           id="whatsapp"
                           name="whatsapp"
                           value="<?= htmlspecialchars($userData['whatsapp'] ?? '+60', ENT_QUOTES, 'UTF-8') ?>"
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600
                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                  focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                  outline-none transition-shadow text-sm">
                </div>

                <!-- Role (read-only) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __('auth.role') ?>
                    </label>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium capitalize
                            <?= match($userData['role'] ?? 'client') {
                                'admin'  => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300',
                                'team'   => 'bg-blue-100   text-blue-700   dark:bg-blue-900/30   dark:text-blue-300',
                                default  => 'bg-green-100  text-green-700  dark:bg-green-900/30  dark:text-green-300',
                            } ?>">
                            <?= __('auth.role_' . ($userData['role'] ?? 'client')) ?>
                        </span>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg
                                   text-sm transition-colors focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        <?= __('general.save') ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- ---- Change Password ---- -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">
                    <?= __('profile.change_password') ?>
                </h2>
            </div>
            <form method="POST" action="<?= $basePath ?>/profile/password" class="px-6 py-5 space-y-4">
                <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

                <!-- Current Password -->
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __('profile.current_password') ?>
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="current_password"
                               name="current_password"
                               required
                               placeholder="••••••••"
                               class="w-full px-4 py-2.5 pr-11 rounded-lg border border-gray-300 dark:border-gray-600
                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                      focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                      outline-none transition-shadow text-sm">
                        <button type="button" onclick="togglePassword('current_password', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- New Password -->
                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __('profile.new_password') ?>
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="new_password"
                               name="new_password"
                               required
                               placeholder="••••••••"
                               class="w-full px-4 py-2.5 pr-11 rounded-lg border border-gray-300 dark:border-gray-600
                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                      focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                      outline-none transition-shadow text-sm">
                        <button type="button" onclick="togglePassword('new_password', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Confirm New Password -->
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __('profile.confirm_new_password') ?>
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="confirm_password"
                               name="confirm_password"
                               required
                               placeholder="••••••••"
                               class="w-full px-4 py-2.5 pr-11 rounded-lg border border-gray-300 dark:border-gray-600
                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                      focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                      outline-none transition-shadow text-sm">
                        <button type="button" onclick="togglePassword('confirm_password', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="px-6 py-2.5 bg-gray-800 hover:bg-gray-900 dark:bg-gray-700 dark:hover:bg-gray-600 text-white font-semibold rounded-lg
                                   text-sm transition-colors focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        <?= __('profile.change_password') ?>
                    </button>
                </div>
            </form>
        </div>

    </div>

    <!-- Right column: Preferences -->
    <div class="space-y-6">

        <!-- Account Info card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex flex-col items-center text-center">
                <div class="w-16 h-16 rounded-full bg-indigo-600 flex items-center justify-center text-white text-2xl font-bold mb-3">
                    <?= strtoupper(mb_substr($authUser['name'], 0, 1)) ?>
                </div>
                <h3 class="font-semibold text-gray-900 dark:text-white text-base">
                    <?= htmlspecialchars($authUser['name'], ENT_QUOTES, 'UTF-8') ?>
                </h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm mt-0.5 break-all">
                    <?= htmlspecialchars($authUser['email'], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <span class="mt-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize
                    <?= match($authUser['role']) {
                        'admin'  => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300',
                        'team'   => 'bg-blue-100   text-blue-700   dark:bg-blue-900/30   dark:text-blue-300',
                        default  => 'bg-green-100  text-green-700  dark:bg-green-900/30  dark:text-green-300',
                    } ?>">
                    <?= __('auth.role_' . $authUser['role']) ?>
                </span>
            </div>
        </div>

        <!-- Preferences card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 space-y-6">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">
                <?= __('profile.preferences') ?>
            </h2>

            <!-- Language -->
            <div>
                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    <?= __('profile.language') ?>
                </p>
                <div class="flex gap-2">
                    <a href="<?= $basePath ?>/lang/en"
                       class="flex-1 text-center px-4 py-2 rounded-lg border text-sm font-medium transition-colors
                              <?= $currentLang === 'en'
                                  ? 'bg-indigo-600 text-white border-indigo-600'
                                  : 'border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' ?>">
                        🇬🇧 English
                    </a>
                    <a href="<?= $basePath ?>/lang/ms"
                       class="flex-1 text-center px-4 py-2 rounded-lg border text-sm font-medium transition-colors
                              <?= $currentLang === 'ms'
                                  ? 'bg-indigo-600 text-white border-indigo-600'
                                  : 'border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' ?>">
                        🇲🇾 Melayu
                    </a>
                </div>
            </div>

            <!-- Dark Mode -->
            <div>
                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    <?= __('profile.dark_mode') ?>
                </p>
                <button data-dark-toggle
                        class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300
                               hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors text-sm font-medium">
                    <span id="darkModeLabel"
                          data-dark-text="<?= __('profile.dark_mode') ?>"
                          data-light-text="<?= __('profile.light_mode') ?>">
                        <?= __('profile.dark_mode') ?>
                    </span>
                    <div class="flex items-center gap-1">
                        <!-- Sun icon -->
                        <svg class="icon-sun w-4 h-4 text-yellow-500 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M18.364 18.364l-.707-.707M6.343 6.343l-.707-.707M12 5a7 7 0 100 14A7 7 0 0012 5z"/>
                        </svg>
                        <!-- Moon icon -->
                        <svg class="icon-moon w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </div>
                </button>
            </div>

        </div>

    </div>
</div>
