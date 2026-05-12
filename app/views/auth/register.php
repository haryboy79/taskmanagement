<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-8">

    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
            <?= __('auth.register_title') ?>
        </h2>
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
            <?= __('auth.register_subtitle') ?>
        </p>
    </div>

    <!-- Register Form -->
    <form method="POST" action="<?= rtrim(BASE_URL, '/') ?>/register" novalidate autocomplete="on">
        <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

        <!-- Full Name -->
        <div class="mb-4">
            <label for="full_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                <?= __('auth.full_name') ?>
            </label>
            <input type="text"
                   id="full_name"
                   name="full_name"
                   value="<?= htmlspecialchars($old['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                   required
                   autocomplete="name"
                   placeholder="Ahmad bin Abdullah"
                   class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600
                          bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                          placeholder-gray-400 dark:placeholder-gray-500
                          focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                          outline-none transition-shadow text-sm">
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                <?= __('auth.email') ?>
            </label>
            <input type="email"
                   id="email"
                   name="email"
                   value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                   required
                   autocomplete="email"
                   placeholder="you@example.com"
                   class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600
                          bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                          placeholder-gray-400 dark:placeholder-gray-500
                          focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                          outline-none transition-shadow text-sm">
        </div>

        <!-- WhatsApp Number -->
        <div class="mb-4">
            <label for="whatsapp" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                <?= __('auth.whatsapp') ?>
            </label>
            <div class="flex">
                <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-600 text-gray-600 dark:text-gray-300 text-sm font-medium">
                    🇲🇾
                </span>
                <input type="tel"
                       id="whatsapp"
                       name="whatsapp"
                       value="<?= htmlspecialchars($old['whatsapp'] ?? '+60', ENT_QUOTES, 'UTF-8') ?>"
                       required
                       autocomplete="tel"
                       placeholder="+601234567890"
                       class="flex-1 px-4 py-2.5 rounded-r-lg border border-gray-300 dark:border-gray-600
                              bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                              placeholder-gray-400 dark:placeholder-gray-500
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                              outline-none transition-shadow text-sm">
            </div>
        </div>

        <!-- Role -->
        <div class="mb-4">
            <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                <?= __('auth.role') ?>
            </label>
            <select id="role"
                    name="role"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                           focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                           outline-none transition-shadow text-sm">
                <?php
                $selectedRole = $old['role'] ?? 'client';
                foreach (['client', 'team', 'admin'] as $r):
                ?>
                <option value="<?= $r ?>" <?= $selectedRole === $r ? 'selected' : '' ?>>
                    <?= __('auth.role_' . $r) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                <?= __('auth.password') ?>
            </label>
            <div class="relative">
                <input type="password"
                       id="password"
                       name="password"
                       required
                       autocomplete="new-password"
                       placeholder="••••••••"
                       class="w-full px-4 py-2.5 pr-11 rounded-lg border border-gray-300 dark:border-gray-600
                              bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                              placeholder-gray-400 dark:placeholder-gray-500
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                              outline-none transition-shadow text-sm">
                <button type="button" aria-label="Show password"
                        onclick="togglePassword('password', this)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Minimum 6 characters</p>
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="confirm_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                <?= __('auth.confirm_password') ?>
            </label>
            <div class="relative">
                <input type="password"
                       id="confirm_password"
                       name="confirm_password"
                       required
                       autocomplete="new-password"
                       placeholder="••••••••"
                       class="w-full px-4 py-2.5 pr-11 rounded-lg border border-gray-300 dark:border-gray-600
                              bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                              placeholder-gray-400 dark:placeholder-gray-500
                              focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                              outline-none transition-shadow text-sm">
                <button type="button" aria-label="Show password"
                        onclick="togglePassword('confirm_password', this)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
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
            <?= __('auth.register') ?>
        </button>
    </form>

    <!-- Login Link -->
    <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
        <?= __('auth.have_account') ?>
        <a href="<?= rtrim(BASE_URL, '/') ?>/login"
           class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300 font-semibold transition-colors">
            <?= __('auth.login') ?>
        </a>
    </p>
</div>
