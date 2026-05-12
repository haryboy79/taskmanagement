<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-8">

    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
            <?= __('auth.login_title') ?>
        </h2>
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
            <?= __('auth.login_subtitle') ?>
        </p>
    </div>

    <!-- Login Form -->
    <form method="POST" action="<?= rtrim(BASE_URL, '/') ?>/login" novalidate autocomplete="on">
        <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                <?= __('auth.email') ?>
            </label>
            <input type="email"
                   id="email"
                   name="email"
                   value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>"
                   required
                   autocomplete="email"
                   placeholder="you@example.com"
                   class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600
                          bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                          placeholder-gray-400 dark:placeholder-gray-500
                          focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:border-indigo-400
                          outline-none transition-shadow text-sm">
        </div>

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                <?= __('auth.password') ?>
            </label>
            <div class="relative">
                <input type="password"
                       id="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full px-4 py-2.5 pr-11 rounded-lg border border-gray-300 dark:border-gray-600
                              bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                              placeholder-gray-400 dark:placeholder-gray-500
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:focus:border-indigo-400
                              outline-none transition-shadow text-sm">
                <button type="button"
                        aria-label="Show password"
                        onclick="togglePassword('password', this)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Submit -->
        <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800
                       text-white font-semibold py-2.5 px-4 rounded-lg
                       focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800
                       transition-colors duration-200 text-sm">
            <?= __('auth.login') ?>
        </button>
    </form>

    <!-- Register Link -->
    <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
        <?= __('auth.no_account') ?>
        <a href="<?= rtrim(BASE_URL, '/') ?>/register"
           class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300 font-semibold transition-colors">
            <?= __('auth.register') ?>
        </a>
    </p>
</div>
